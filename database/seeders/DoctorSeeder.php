<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'Dr. Maria Reyes', 'specialization' => 'OB-GYNE', 'bio' => 'Maternal care, prenatal checkups, and women\'s health services.'],
            ['name' => 'Dr. Paolo Santos', 'specialization' => 'Pediatrics', 'bio' => 'Child wellness, immunizations, and pediatric consultations.'],
            ['name' => 'Dr. Angela Cruz', 'specialization' => 'General Medicine', 'bio' => 'Primary care consultations for common illnesses and referrals.'],
            ['name' => 'Dr. Carlo Dela Peña', 'specialization' => 'Internal Medicine', 'bio' => 'Management of chronic conditions like hypertension and diabetes.'],
            ['name' => 'Dr. Liza Mendoza', 'specialization' => 'Family Medicine', 'bio' => 'Community-based care for patients of all ages.'],
            ['name' => 'Dr. Ramon Villanueva', 'specialization' => 'Dermatology', 'bio' => 'Skin care consultations for rashes, allergies, and infections.'],
            ['name' => 'Dr. Sheila Navarro', 'specialization' => 'ENT', 'bio' => 'Ear, nose, and throat consultations and basic procedures.'],
            ['name' => 'Dr. Jun Bautista', 'specialization' => 'Ophthalmology', 'bio' => 'Eye checkups, vision screening, and eye health counseling.'],
            ['name' => 'Dr. Nina Torres', 'specialization' => 'Orthopedics', 'bio' => 'Musculoskeletal consultations for sprains, injuries, and joint pain.'],
            ['name' => 'Dr. Mark Garcia', 'specialization' => 'Dentistry', 'bio' => 'Basic dental consultations, oral health advice, and referrals.'],
        ];

        foreach ($doctors as $doctor) {
            $slugName = Str::of($doctor['name'])->lower()->replace(['dr.', 'dr'], '')->squish();
            $doctor['photo'] = 'doctors/' . Str::slug((string) $slugName) . '.jpg';

            Doctor::query()->updateOrCreate(
                ['name' => $doctor['name']],
                $doctor
            );
        }
    }
}
