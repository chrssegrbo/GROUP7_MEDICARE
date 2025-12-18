<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = Doctor::query()->get();

        $slots = [
            ['start' => '09:00:00', 'end' => '09:30:00'],
            ['start' => '09:30:00', 'end' => '10:00:00'],
            ['start' => '10:00:00', 'end' => '10:30:00'],
            ['start' => '10:30:00', 'end' => '11:00:00'],
            ['start' => '11:00:00', 'end' => '11:30:00'],
            ['start' => '13:00:00', 'end' => '13:30:00'],
            ['start' => '13:30:00', 'end' => '14:00:00'],
            ['start' => '14:00:00', 'end' => '14:30:00'],
            ['start' => '14:30:00', 'end' => '15:00:00'],
            ['start' => '15:00:00', 'end' => '15:30:00'],
        ];

        $startDate = Carbon::today();
        $daysToGenerate = 31;

        foreach ($doctors as $doctor) {
            for ($day = 0; $day < $daysToGenerate; $day++) {
                $date = $startDate->copy()->addDays($day)->toDateString();

                foreach ($slots as $slot) {
                    Schedule::query()->updateOrCreate(
                        [
                            'doctor_id' => $doctor->id,
                            'date' => $date,
                            'start_time' => $slot['start'],
                            'end_time' => $slot['end'],
                        ],
                        [
                            'is_available' => true,
                        ]
                    );
                }
            }
        }
    }
}
