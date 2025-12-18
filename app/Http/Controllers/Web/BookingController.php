<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function doctors()
    {
        $doctors = Doctor::query()->orderBy('name')->get();

        return view('DoctorListPage', [
            'doctors' => $doctors,
        ]);
    }

    public function dateTime(Doctor $doctor)
    {
        $monthParam = request('month');
        $month = $monthParam
            ? Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth()
            : Carbon::today()->startOfMonth();

        $holidayDates = [];
        if ($month->month === 12) {
            $holidayDays = [24, 25, 30, 31];
            foreach ($holidayDays as $d) {
                $holidayDates[] = Carbon::create($month->year, 12, $d)->toDateString();
            }
        }
        $holidaySet = array_fill_keys($holidayDates, true);

        $gridStart = $month->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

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

            $start = (string) $schedule->start_time;
            $end = (string) $schedule->end_time;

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

            $days[] = [
                'date' => $dateKey,
                'day' => $cursor->day,
                'inMonth' => $cursor->month === $month->month,
                'isToday' => $cursor->isToday(),
                'isSunday' => $cursor->isSunday(),
                'isHoliday' => $isHoliday,
            ];
            $cursor->addDay();
        }

        return view('DateTimePage', [
            'doctor' => $doctor,
            'month' => $month,
            'days' => $days,
            'availability' => $availability,
            'holidayDates' => $holidayDates,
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

            if (! $schedule->is_available) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'This schedule is no longer available.',
                ]);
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

    public function appointments(Request $request)
    {
        $userId = Auth::id();

        $appointments = Appointment::query()
            ->where('user_id', $userId)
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
}
