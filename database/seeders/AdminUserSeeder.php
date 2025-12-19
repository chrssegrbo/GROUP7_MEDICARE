<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = Doctor::query()->orderBy('name')->get();

        $startPin = 123456;
        $index = 0;

        foreach ($doctors as $doctor) {
            $pin = (string) ($startPin + $index);

            AdminUser::query()->updateOrCreate(
                ['doctor_id' => $doctor->id],
                [
                    'name' => $doctor->name . ' Secretary',
                    'role' => 'secretary',
                    'doctor_id' => $doctor->id,
                    'pin_hash' => Hash::make($pin),
                ]
            );

            $index++;
        }
    }
}
