<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminAppointmentsController extends Controller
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

        $rangeStart = Carbon::today();
        $rangeEnd = Carbon::create((int) Carbon::now()->year, 12, 31);

        $view = (string) $request->query('view', 'month');
        if (! in_array($view, ['day', 'week', 'month'], true)) {
            $view = 'month';
        }

        $selectedDateParam = $request->query('date');
        $selectedDate = $selectedDateParam
            ? Carbon::createFromFormat('Y-m-d', (string) $selectedDateParam)->startOfDay()
            : Carbon::today()->startOfDay();

        if ($selectedDate->lt($rangeStart)) {
            $selectedDate = $rangeStart->copy();
        }

        $monthParam = $request->query('month');
        $month = $monthParam
            ? Carbon::createFromFormat('Y-m', (string) $monthParam)->startOfMonth()
            : $selectedDate->copy()->startOfMonth();

        if ($month->lt($rangeStart->copy()->startOfMonth())) {
            $month = $rangeStart->copy()->startOfMonth();
        }

        $periodStart = $month->copy()->startOfMonth();
        $periodEnd = $month->copy()->endOfMonth();

        if ($view === 'day') {
            $periodStart = $selectedDate->copy();
            $periodEnd = $selectedDate->copy();
        }

        if ($view === 'week') {
            $periodStart = $selectedDate->copy()->startOfWeek(Carbon::MONDAY);
            $periodEnd = $periodStart->copy()->addDays(6);
        }

        if ($periodStart->lt($rangeStart)) {
            $periodStart = $rangeStart->copy();
        }
        if ($periodEnd->gt($rangeEnd)) {
            $periodEnd = $rangeEnd->copy();
        }

        $appointments = Appointment::query()
            ->with(['user', 'schedule'])
            ->where('doctor_id', $doctor->id)
            ->whereIn('status', ['PENDING', 'COMPLETED', 'CANCELLED'])
            ->whereHas('schedule', function ($q) use ($periodStart, $periodEnd) {
                $q->whereBetween('date', [$periodStart->toDateString(), $periodEnd->toDateString()]);
            })
            ->get()
            ->sortBy(function ($a) {
                $d = optional($a->schedule?->date)->toDateString() ?? '9999-12-31';
                $t = (string) ($a->schedule?->start_time ?? '99:99:99');
                return $d . ' ' . $t;
            })
            ->values();

        $days = [];
        foreach ($appointments as $appt) {
            $dateKey = optional($appt->schedule?->date)->toDateString();
            if (! $dateKey) {
                continue;
            }

            $days[$dateKey] ??= [
                'date' => $dateKey,
                'appointments' => [],
            ];

            $days[$dateKey]['appointments'][] = $appt;
        }
        ksort($days);

        return view('AdminAppointmentsPage', [
            'admin' => $admin,
            'doctor' => $doctor,
            'view' => $view,
            'month' => $month,
            'selectedDate' => $selectedDate,
            'days' => array_values($days),
            'rangeStart' => $rangeStart,
            'rangeEnd' => $rangeEnd,
        ]);
    }
}
