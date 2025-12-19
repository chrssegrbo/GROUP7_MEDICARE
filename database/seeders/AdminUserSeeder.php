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
        $doctor = Doctor::query()->where('name', 'Dr. Liza Mendoza')->first();

        AdminUser::query()->updateOrCreate(
            ['doctor_id' => $doctor?->id],
            [
                'name' => 'Liza Mendoza Secretary',
                'role' => 'secretary',
                'doctor_id' => $doctor?->id,
                'pin_hash' => Hash::make('123456'),
            ]
        );
    }
}
