<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function doctors(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $normalizedQuery = strtolower(preg_replace('/[^a-z0-9]+/i', '', $query));

        $aliasToCanonical = [
            'opthal' => 'ophthalmology',
            'opthalmology' => 'ophthalmology',
            'ophthal' => 'ophthalmology',
            'pedia' => 'pediatrics',
            'peds' => 'pediatrics',
        ];

        $searchTerms = [$normalizedQuery];
        if ($normalizedQuery !== '') {
            foreach ($aliasToCanonical as $alias => $canonical) {
                if ($normalizedQuery === $alias) {
                    $searchTerms[] = $canonical;
                }
            }
        }
        $searchTerms = array_values(array_unique(array_filter($searchTerms)));

        $monthStart = Carbon::today()->startOfMonth()->toDateString();
        $monthEnd = Carbon::today()->endOfMonth()->toDateString();

        $doctors = Doctor::query()
            ->when(count($searchTerms) > 0 && $searchTerms[0] !== '', function ($q) use ($searchTerms) {
                $nameExpr = "REPLACE(REPLACE(REPLACE(LOWER(name), ' ', ''), '-', ''), '.', '')";
                $specExpr = "REPLACE(REPLACE(REPLACE(REPLACE(LOWER(specialization), ' ', ''), '-', ''), '.', ''), '/', '')";

                $q->where(function ($sub) use ($searchTerms, $nameExpr, $specExpr) {
                    foreach ($searchTerms as $i => $term) {
                        $method = $i === 0 ? 'where' : 'orWhere';
                        $subseq = null;
                        if (strlen($term) >= 3) {
                            $subseq = '%' . implode('%', str_split($term)) . '%';
                        }

                        $sub->{$method}(function ($inner) use ($term, $nameExpr, $specExpr) {
                            $inner->whereRaw($nameExpr . ' LIKE ?', ['%' . $term . '%'])
                                ->orWhereRaw($specExpr . ' LIKE ?', ['%' . $term . '%']);
                        });

                        if ($subseq) {
                            $sub->orWhere(function ($inner) use ($subseq, $nameExpr, $specExpr) {
                                $inner->whereRaw($nameExpr . ' LIKE ?', [$subseq])
                                    ->orWhereRaw($specExpr . ' LIKE ?', [$subseq]);
                            });
                        }
                    }
                });
            })
            ->withCount([
                'schedules as available_this_month_count' => function ($q) use ($monthStart, $monthEnd) {
                    $q->where('is_available', true)
                        ->whereBetween('date', [$monthStart, $monthEnd]);
                },
            ])
            ->orderBy('name')
            ->get();

        return view('DoctorListPage', [
            'doctors' => $doctors,
            'query' => $query,
        ]);
    }

    public function dateTime(Doctor $doctor)
    {
        $monthParam = request('month');
        $month = $monthParam
            ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
            : Carbon::today()->startOfMonth();

        $now = Carbon::now();

        $holidayDates = [];
        if ($month->month === 12) {
            $holidayDays = [24, 25, 30, 31];
            foreach ($holidayDays as $d) {
                $holidayDates[] = Carbon::create($month->year, 12, $d)->toDateString();
            }
        }
        if ($month->month === 1) {
            $holidayDays = [1, 2];
            foreach ($holidayDays as $d) {
                $holidayDates[] = Carbon::create($month->year, 1, $d)->toDateString();
            }
        }
        $holidaySet = array_fill_keys($holidayDates, true);

        $gridStart = $month->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        $leaveDates = DoctorLeave::query()
            ->where('doctor_id', $doctor->id)
            ->whereBetween('date', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->pluck('date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->all();
        $leaveSet = array_fill_keys($leaveDates, true);

        $schedules = $doctor->schedules()
            ->where('is_available', true)
            ->whereBetween('date', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        $availability = [];
        foreach ($schedules as $schedule) {
            $dateKey = $schedule->date->format('Y-m-d');

            if ($schedule->date->month !== $month->month) {
                continue;
            }

            if ($schedule->date->isSunday()) {
                continue;
            }

            if (isset($holidaySet[$dateKey])) {
                continue;
            }

            if (isset($leaveSet[$dateKey])) {
                continue;
            }

            $start = (string) $schedule->start_time;
            $end = (string) $schedule->end_time;

            try {
                $slotStart = Carbon::createFromFormat('Y-m-d H:i:s', $dateKey . ' ' . $start);
            } catch (\Throwable $e) {
                $slotStart = Carbon::parse($dateKey . ' ' . $start);
            }

            if ($slotStart->lte($now)) {
                continue;
            }

            $session = null;
            if ($start >= '09:00:00' && $end <= '11:30:00') {
                $session = 'AM';
            } elseif ($start >= '13:00:00' && $end <= '15:30:00') {
                $session = 'PM';
            }

            if (! $session) {
                continue;
            }

            $availability[$dateKey] ??= [
                'AM' => ['count' => 0, 'slots' => []],
                'PM' => ['count' => 0, 'slots' => []],
            ];

            if ($availability[$dateKey][$session]['count'] >= 5) {
                continue;
            }

            $availability[$dateKey][$session]['count']++;
            $availability[$dateKey][$session]['slots'][] = [
                'id' => $schedule->id,
                'date' => $dateKey,
                'start_time' => $start,
                'end_time' => $end,
            ];
        }

        $days = [];
        $cursor = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $dateKey = $cursor->toDateString();
            $isHoliday = isset($holidaySet[$dateKey]);
            $isLeave = isset($leaveSet[$dateKey]);

            $days[] = [
                'date' => $dateKey,
                'day' => $cursor->day,
                'inMonth' => $cursor->month === $month->month,
                'isToday' => $cursor->isToday(),
                'isSunday' => $cursor->isSunday(),
                'isHoliday' => $isHoliday,
                'isLeave' => $isLeave,
            ];
            $cursor->addDay();
        }

        return view('DateTimePage', [
            'doctor' => $doctor,
            'month' => $month,
            'days' => $days,
            'availability' => $availability,
            'holidayDates' => $holidayDates,
            'leaveDates' => $leaveDates,
        ]);
    }

    public function book(Request $request)
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
        ]);

        $userId = Auth::id();

        DB::transaction(function () use ($validated, $userId) {
            $schedule = Schedule::query()
                ->whereKey($validated['schedule_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $slotStart = Carbon::parse($schedule->date->format('Y-m-d') . ' ' . (string) $schedule->start_time);
            if ($slotStart->lte(Carbon::now())) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'This schedule is no longer available.',
                ]);
            }

            if (! $schedule->is_available) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'This schedule is no longer available.',
                ]);
            }

            $scheduleDateKey = optional($schedule->date)->toDateString();
            if ($scheduleDateKey) {
                $onLeave = DoctorLeave::query()
                    ->where('doctor_id', $schedule->doctor_id)
                    ->where('date', $scheduleDateKey)
                    ->exists();

                if ($onLeave) {
                    throw ValidationException::withMessages([
                        'schedule_id' => 'This doctor is on leave for the selected date.',
                    ]);
                }
            }

            Appointment::create([
                'user_id' => $userId,
                'doctor_id' => $schedule->doctor_id,
                'schedule_id' => $schedule->id,
                'status' => 'PENDING',
            ]);

            $schedule->update(['is_available' => false]);
        });

        return redirect()->route('appointments.index');
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
        ]);

        $userId = Auth::id();
        $userName = (string) (Auth::user()?->name ?? '');

        $schedule = Schedule::query()
            ->with('doctor')
            ->whereKey($validated['schedule_id'])
            ->firstOrFail();

        $slotStart = Carbon::parse($schedule->date->format('Y-m-d') . ' ' . (string) $schedule->start_time);
        if ($slotStart->lte(Carbon::now())) {
            return response()->json([
                'message' => 'This schedule is no longer available.',
            ], 409);
        }

        if (! $schedule->is_available) {
            return response()->json([
                'message' => 'This schedule is no longer available.',
            ], 409);
        }

        $scheduleDateKey = optional($schedule->date)->toDateString();
        if ($scheduleDateKey) {
            $onLeave = DoctorLeave::query()
                ->where('doctor_id', $schedule->doctor_id)
                ->where('date', $scheduleDateKey)
                ->exists();

            if ($onLeave) {
                return response()->json([
                    'message' => 'This doctor is on leave for the selected date.',
                ], 409);
            }
        }

        $appointment = DB::transaction(function () use ($userId, $schedule) {
            Appointment::query()
                ->where('user_id', $userId)
                ->where('status', 'DRAFT')
                ->delete();

            return Appointment::create([
                'user_id' => $userId,
                'doctor_id' => $schedule->doctor_id,
                'schedule_id' => $schedule->id,
                'status' => 'DRAFT',
            ]);
        });

        return response()->json([
            'appointment_id' => $appointment->id,
            'user_name' => $userName,
            'doctor_name' => (string) ($schedule->doctor?->name ?? ''),
            'doctor_specialization' => (string) ($schedule->doctor?->specialization ?? ''),
            'date' => optional($schedule->date)->format('Y-m-d'),
            'start_time' => (string) $schedule->start_time,
            'end_time' => (string) $schedule->end_time,
        ]);
    }

    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => ['required', 'integer', 'exists:appointments,id'],
        ]);

        $userId = Auth::id();

        DB::transaction(function () use ($validated, $userId) {
            $appointment = Appointment::query()
                ->whereKey($validated['appointment_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $appointment->user_id !== (int) $userId) {
                abort(403);
            }

            if ($appointment->status !== 'DRAFT') {
                throw ValidationException::withMessages([
                    'appointment_id' => 'This booking can no longer be confirmed.',
                ]);
            }

            $schedule = Schedule::query()
                ->whereKey($appointment->schedule_id)
                ->lockForUpdate()
                ->firstOrFail();

            $slotStart = Carbon::parse($schedule->date->format('Y-m-d') . ' ' . (string) $schedule->start_time);
            if ($slotStart->lte(Carbon::now())) {
                $appointment->update(['status' => 'CANCELLED']);

                throw ValidationException::withMessages([
                    'appointment_id' => 'This schedule is no longer available.',
                ]);
            }

            if (! $schedule->is_available) {
                $appointment->update(['status' => 'CANCELLED']);

                throw ValidationException::withMessages([
                    'appointment_id' => 'This schedule is no longer available.',
                ]);
            }

            $scheduleDateKey = optional($schedule->date)->toDateString();
            if ($scheduleDateKey) {
                $onLeave = DoctorLeave::query()
                    ->where('doctor_id', $schedule->doctor_id)
                    ->where('date', $scheduleDateKey)
                    ->exists();

                if ($onLeave) {
                    $appointment->update(['status' => 'CANCELLED']);

                    throw ValidationException::withMessages([
                        'appointment_id' => 'This doctor is on leave for the selected date.',
                    ]);
                }
            }

            $appointment->update(['status' => 'PENDING']);
            $schedule->update(['is_available' => false]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Booked successfully',
                'redirect' => route('appointments.index'),
            ]);
        }

        return redirect()->route('appointments.index')->with('toast', 'Booked successfully');
    }

    public function appointments(Request $request)
    {
        $userId = Auth::id();

        $appointments = Appointment::query()
            ->where('user_id', $userId)
            ->whereIn('status', ['PENDING', 'COMPLETED', 'CANCELLED'])
            ->with(['doctor', 'schedule'])
            ->orderByDesc('created_at')
            ->get();

        return view('MyAppointmentsPage', [
            'appointments' => $appointments,
        ]);
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        $userId = Auth::id();

        if ((int) $appointment->user_id !== (int) $userId) {
            abort(403);
        }

        $cancelled = false;

        DB::transaction(function () use ($appointment) {
            $appointment->refresh();

            if ($appointment->status !== 'PENDING') {
                return;
            }

            $appointment->update(['status' => 'CANCELLED']);

            $schedule = Schedule::query()
                ->whereKey($appointment->schedule_id)
                ->lockForUpdate()
                ->first();

            if ($schedule) {
                $schedule->update(['is_available' => true]);
            }
        });

        $appointment->refresh();
        $cancelled = $appointment->status === 'CANCELLED';

        return redirect()
            ->route('appointments.index')
            ->with('toast', $cancelled ? 'Booking cancelled successfully' : 'No changes were made');
    }

    public function destroy(Request $request, Appointment $appointment)
    {
        $userId = Auth::id();

        if ((int) $appointment->user_id !== (int) $userId) {
            abort(403);
        }

        if ($appointment->status !== 'CANCELLED') {
            return redirect()
                ->route('appointments.index')
                ->with('toast', 'Only cancelled appointments can be deleted');
        }

        $appointment->delete();

        return redirect()
            ->route('appointments.index')
            ->with('toast', 'Appointment deleted successfully');
    }
}
