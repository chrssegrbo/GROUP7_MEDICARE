<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request, Doctor $doctor): JsonResponse
    {
        $onlyAvailable = filter_var($request->query('available', true), FILTER_VALIDATE_BOOL);

        $query = $doctor->schedules()->orderBy('date')->orderBy('start_time');

        if ($onlyAvailable) {
            $query->where('is_available', true);
        }

        return response()->json($query->get());
    }
}
