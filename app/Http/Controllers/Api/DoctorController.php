<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;

class DoctorController extends Controller
{
    public function index(): JsonResponse
    {
        $doctors = Doctor::query()->orderBy('name')->get();

        return response()->json($doctors);
    }

    public function show(Doctor $doctor): JsonResponse
    {
        return response()->json($doctor);
    }
}
