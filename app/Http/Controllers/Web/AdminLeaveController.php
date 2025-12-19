<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminLeaveController extends Controller
{
    public function index(Request $request)
    {
        $admin = AdminUser::query()->findOrFail((int) $request->session()->get('admin_user_id'));

        $doctor = null;
        if ($admin->doctor_id) {
            $doctor = Doctor::query()->find($admin->doctor_id);
        }
        $doctor ??= Doctor::query()->where('name', 'Dr. Liza Mendoza')->first();

        if (! $doctor) {
            abort(404);
        }

        $monthParam = $request->query('month');
        $month = $monthParam
            ? Carbon::createFromFormat('Y-m', (string) $monthParam)->startOfMonth()
            : Carbon::today()->startOfMonth();

        $gridStart = $month->copy()->startOfMonth()->startOfWeek(Carbon::SUNDAY);
        $gridEnd = $month->copy()->endOfMonth()->endOfWeek(Carbon::SATURDAY);

        $today = Carbon::today();

        $leaveSet = DoctorLeave::query()
            ->where('doctor_id', $doctor->id)
            ->whereBetween('date', [$gridStart->toDateString(), $gridEnd->toDateString()])
            ->pluck('date')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->flip()
            ->all();

        $days = [];
        $cursor = $gridStart->copy();
        while ($cursor->lte($gridEnd)) {
            $dateKey = $cursor->toDateString();

            $isHoliday = false;
            if ($cursor->month === 12 && in_array($cursor->day, [24, 25, 30, 31], true)) {
                $isHoliday = true;
            }
            if ($cursor->month === 1 && in_array($cursor->day, [1, 2], true)) {
                $isHoliday = true;
            }

            $isPast = $cursor->copy()->startOfDay()->lt($today);

            $days[] = [
                'date' => $dateKey,
                'day' => $cursor->day,
                'inMonth' => $cursor->month === $month->month,
                'isToday' => $cursor->isToday(),
                'isSunday' => $cursor->isSunday(),
                'isLeave' => isset($leaveSet[$dateKey]),
                'isHoliday' => $isHoliday,
                'isPast' => $isPast,
            ];

            $cursor->addDay();
        }

        return view('AdminLeaveCalendarPage', [
            'admin' => $admin,
            'doctor' => $doctor,
            'month' => $month,
            'days' => $days,
        ]);
    }

    public function toggle(Request $request)
    {
        $admin = AdminUser::query()->findOrFail((int) $request->session()->get('admin_user_id'));

        $doctor = null;
        if ($admin->doctor_id) {
            $doctor = Doctor::query()->find($admin->doctor_id);
        }
        $doctor ??= Doctor::query()->where('name', 'Dr. Liza Mendoza')->first();

        if (! $doctor) {
            abort(404);
        }

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $date = (string) $validated['date'];

        $dateCarbon = Carbon::createFromFormat('Y-m-d', $date)->startOfDay();
        if ($dateCarbon->lt(Carbon::today())) {
            return back()->withErrors([
                'date' => 'You cannot change leave for past dates.',
            ]);
        }

        $isHoliday = false;
        if ($dateCarbon->month === 12 && in_array($dateCarbon->day, [24, 25, 30, 31], true)) {
            $isHoliday = true;
        }
        if ($dateCarbon->month === 1 && in_array($dateCarbon->day, [1, 2], true)) {
            $isHoliday = true;
        }
        if ($isHoliday) {
            return back()->withErrors([
                'date' => 'You cannot set leave on holidays.',
            ]);
        }

        $existing = DoctorLeave::query()
            ->where('doctor_id', $doctor->id)
            ->where('date', $date)
            ->first();

        if ($existing) {
            $existing->delete();
            return redirect()->back()->with('toast', 'Leave removed');
        }

        DoctorLeave::create([
            'doctor_id' => $doctor->id,
            'date' => $date,
        ]);

        return redirect()->back()->with('toast', 'Leave added');
    }
}
