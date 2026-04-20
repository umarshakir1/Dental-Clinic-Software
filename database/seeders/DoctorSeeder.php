<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'name' => 'Dr. James Wilson',
                'email' => 'james.wilson@dental.com',
                'specialization' => 'General Dentistry',
                'phone' => '+1 (555) 201-0001',
                'experience_years' => 12,
                'consultation_fee' => 100.00,
                'bio' => 'Experienced general dentist with focus on preventive care.',
            ],
            [
                'name' => 'Dr. Emily Chen',
                'email' => 'emily.chen@dental.com',
                'specialization' => 'Orthodontics',
                'phone' => '+1 (555) 201-0002',
                'experience_years' => 8,
                'consultation_fee' => 150.00,
                'bio' => 'Specialist in braces, Invisalign and jaw alignment corrections.',
            ],
            [
                'name' => 'Dr. Michael Torres',
                'email' => 'michael.torres@dental.com',
                'specialization' => 'Periodontology',
                'phone' => '+1 (555) 201-0003',
                'experience_years' => 15,
                'consultation_fee' => 130.00,
                'bio' => 'Gum disease specialist with extensive surgical experience.',
            ],
            [
                'name' => 'Dr. Sarah Ahmed',
                'email' => 'sarah.ahmed@dental.com',
                'specialization' => 'Endodontics',
                'phone' => '+1 (555) 201-0004',
                'experience_years' => 10,
                'consultation_fee' => 120.00,
                'bio' => 'Root canal therapy and dental pain management specialist.',
            ],
        ];

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        foreach ($doctors as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'              => $data['name'],
                    'password'          => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $user->assignRole('doctor');

            $doctor = Doctor::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'specialization'   => $data['specialization'],
                    'phone'            => $data['phone'],
                    'experience_years' => $data['experience_years'],
                    'consultation_fee' => $data['consultation_fee'],
                    'bio'              => $data['bio'],
                    'is_active'        => true,
                ]
            );

            foreach ($days as $day) {
                DoctorSchedule::firstOrCreate(
                    ['doctor_id' => $doctor->id, 'day_of_week' => $day],
                    [
                        'start_time'    => '09:00:00',
                        'end_time'      => '17:00:00',
                        'slot_duration' => 30,
                        'is_available'  => true,
                    ]
                );
            }
        }
    }
}
