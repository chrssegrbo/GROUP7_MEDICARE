<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'Dr. Maria Reyes', 'specialization' => 'OB-GYNE', 'bio' => 'Maternal care, prenatal checkups, and women\'s health services.', 'photo' => 'obgyne.png'],
            ['name' => 'Dr. Paolo Santos', 'specialization' => 'Pediatrics', 'bio' => 'Child wellness, immunizations, and pediatric consultations.', 'photo' => 'pedia.png'],
            ['name' => 'Dr. Angela Cruz', 'specialization' => 'General Medicine', 'bio' => 'Primary care consultations for common illnesses and referrals.', 'photo' => 'general.png'],
            ['name' => 'Dr. Carlo Dela Peña', 'specialization' => 'Internal Medicine', 'bio' => 'Management of chronic conditions like hypertension and diabetes.', 'photo' => 'internal.png'],
            ['name' => 'Dr. Liza Mendoza', 'specialization' => 'Family Medicine', 'bio' => 'Community-based care for patients of all ages.', 'photo' => 'fam.png'],
            ['name' => 'Dr. Ramon Villanueva', 'specialization' => 'Dermatology', 'bio' => 'Skin care consultations for rashes, allergies, and infections.', 'photo' => 'derma.png'],
            ['name' => 'Dr. Sheila Navarro', 'specialization' => 'ENT', 'bio' => 'Ear, nose, and throat consultations and basic procedures.', 'photo' => 'ENT.png'],
            ['name' => 'Dr. Jun Bautista', 'specialization' => 'Ophthalmology', 'bio' => 'Eye checkups, vision screening, and eye health counseling.', 'photo' => 'opthal.png'],
            ['name' => 'Dr. Nina Torres', 'specialization' => 'Orthopedics', 'bio' => 'Musculoskeletal consultations for sprains, injuries, and joint pain.', 'photo' => 'ortho.png'],
            ['name' => 'Dr. Mark Garcia', 'specialization' => 'Dentistry', 'bio' => 'Basic dental consultations, oral health advice, and referrals.', 'photo' => 'dentist.png'],
            ['name' => 'Dr. Kevin Lim', 'specialization' => 'Cardiology', 'bio' => 'Heart health screening, ECG interpretation, and cardiovascular consultations.', 'photo' => 'cardio.png'],
            ['name' => 'Dr. Jasmine Flores', 'specialization' => 'Neurology', 'bio' => 'Consultations for headaches, dizziness, and neurologic symptoms assessment.', 'photo' => 'neuron.png'],
        ];

        foreach ($doctors as $doctor) {
            Doctor::query()->updateOrCreate(
                ['name' => $doctor['name']],
                $doctor
            );
        }
    }
}
