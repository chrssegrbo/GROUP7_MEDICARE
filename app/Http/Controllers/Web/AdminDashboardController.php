<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $admin = AdminUser::query()->findOrFail((int) $request->session()->get('admin_user_id'));

        $doctor = null;
        if ($admin->doctor_id) {
            $doctor = Doctor::query()->find($admin->doctor_id);
        }
        $doctor ??= Doctor::query()->where('name', 'Dr. Liza Mendoza')->first();

        $start = Carbon::today();
        $end = Carbon::create((int) Carbon::now()->year, 12, 31);

        $now = Carbon::now();
        $today = Carbon::today()->toDateString();

        $appointments = Appointment::query()
            ->with(['user', 'schedule'])
            ->where('doctor_id', $doctor?->id)
            ->whereIn('status', ['PENDING', 'COMPLETED', 'CANCELLED'])
            ->whereHas('schedule', function ($q) use ($start, $end) {
                $q->whereBetween('date', [$start->toDateString(), $end->toDateString()]);
            })
            ->get()
            ->sortBy(function ($a) {
                $d = optional($a->schedule?->date)->toDateString() ?? '9999-12-31';
                $t = (string) ($a->schedule?->start_time ?? '99:99:99');
                return $d . ' ' . $t;
            })
            ->values();

        $totalAppointments = $appointments->count();

        $appointmentsToday = $appointments->filter(function ($appt) use ($today) {
            return optional($appt->schedule?->date)->toDateString() === $today;
        })->values();

        $completedToday = $appointmentsToday->where('status', 'COMPLETED')->count();
        $cancelledCount = $appointments->where('status', 'CANCELLED')->count();
        $completionRate = $appointmentsToday->count() > 0
            ? (int) round(($completedToday / $appointmentsToday->count()) * 100)
            : 0;

        $upcomingAppointments = $appointments
            ->filter(function ($appt) use ($now) {
                if ($appt->status !== 'PENDING') {
                    return false;
                }

                $date = optional($appt->schedule?->date)->toDateString();
                $time = (string) ($appt->schedule?->start_time ?? '00:00:00');
                if (! $date) {
                    return false;
                }

                return Carbon::parse($date . ' ' . $time)->gt($now);
            })
            ->values();

        $upcomingCount = $upcomingAppointments->count();
        $nextUpcoming = $upcomingAppointments->first();

        $nextUpcomingLabel = null;
        if ($nextUpcoming) {
            $nextDate = optional($nextUpcoming->schedule?->date)?->copy();
            $nextTime = (string) ($nextUpcoming->schedule?->start_time ?? '00:00:00');
            $isMorning = $nextTime < '12:00:00';

            if ($nextDate?->isToday()) {
                $nextUpcomingLabel = $isMorning ? 'Today morning' : 'Today afternoon';
            } elseif ($nextDate?->isTomorrow()) {
                $nextUpcomingLabel = $isMorning ? 'Tomorrow morning' : 'Tomorrow afternoon';
            } elseif ($nextDate) {
                $nextUpcomingLabel = $nextDate->format('M d') . ($isMorning ? ' morning' : ' afternoon');
            }
        }

        return view('AdminDashboardPage', [
            'admin' => $admin,
            'doctor' => $doctor,
            'totalAppointments' => $totalAppointments,
            'completedToday' => $completedToday,
            'cancelledCount' => $cancelledCount,
            'completionRate' => $completionRate,
            'upcomingCount' => $upcomingCount,
            'nextUpcomingLabel' => $nextUpcomingLabel,
            'rangeStart' => $start,
            'rangeEnd' => $end,
        ]);
    }

    public function complete(Request $request, Appointment $appointment)
    {
        $admin = AdminUser::query()->findOrFail((int) $request->session()->get('admin_user_id'));

        if ($admin->doctor_id && (int) $appointment->doctor_id !== (int) $admin->doctor_id) {
            abort(403);
        }

        if ($appointment->status !== 'PENDING') {
            return redirect()->back()->with('toast', 'No changes were made');
        }

        $appointment->loadMissing('schedule');
        $apptDate = $appointment->schedule?->date;
        if (! $apptDate || ! $apptDate->isToday()) {
            return redirect()->back()->withErrors([
                'appointment' => "You can only mark complete for today's appointments.",
            ]);
        }

        $appointment->update(['status' => 'COMPLETED']);

        return redirect()->back()->with('toast', 'Appointment marked as completed');
    }
}
