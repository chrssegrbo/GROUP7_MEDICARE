<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AppointmentController extends Controller
{
    public function show(Appointment $appointment): JsonResponse
    {
        $appointment->load(['user', 'doctor', 'schedule']);

        return response()->json($appointment);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
        ]);

        $appointment = DB::transaction(function () use ($validated) {
            $schedule = Schedule::query()
                ->whereKey($validated['schedule_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (! $schedule->is_available) {
                abort(Response::HTTP_CONFLICT, 'Schedule is no longer available.');
            }

            $appointment = Appointment::create([
                'user_id' => $validated['user_id'],
                'doctor_id' => $schedule->doctor_id,
                'schedule_id' => $schedule->id,
                'status' => 'PENDING',
            ]);

            $schedule->update(['is_available' => false]);

            return $appointment;
        });

        $appointment->load(['user', 'doctor', 'schedule']);

        return response()->json($appointment, Response::HTTP_CREATED);
    }

    public function cancel(Appointment $appointment): JsonResponse
    {
        if ($appointment->status !== 'PENDING') {
            return response()->json([
                'message' => 'Only PENDING appointments can be cancelled.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        DB::transaction(function () use ($appointment) {
            $appointment->refresh();

            $appointment->update(['status' => 'CANCELLED']);

            $schedule = Schedule::query()
                ->whereKey($appointment->schedule_id)
                ->lockForUpdate()
                ->first();

            if ($schedule) {
                $schedule->update(['is_available' => true]);
            }
        });

        $appointment->load(['user', 'doctor', 'schedule']);

        return response()->json($appointment);
    }
}
