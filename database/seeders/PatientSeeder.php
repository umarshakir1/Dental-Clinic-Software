<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            ['first_name'=>'John',    'last_name'=>'Smith',    'dob'=>'1985-03-15','gender'=>'male',  'phone'=>'+1-555-301-0001','email'=>'john.smith@email.com',   'blood_group'=>'A+','allergies'=>'Penicillin'],
            ['first_name'=>'Maria',   'last_name'=>'Garcia',   'dob'=>'1990-07-22','gender'=>'female','phone'=>'+1-555-301-0002','email'=>'maria.garcia@email.com',  'blood_group'=>'B+','allergies'=>null],
            ['first_name'=>'Robert',  'last_name'=>'Johnson',  'dob'=>'1978-11-08','gender'=>'male',  'phone'=>'+1-555-301-0003','email'=>'robert.j@email.com',      'blood_group'=>'O+','allergies'=>'Latex'],
            ['first_name'=>'Emily',   'last_name'=>'Davis',    'dob'=>'1995-05-30','gender'=>'female','phone'=>'+1-555-301-0004','email'=>'emily.d@email.com',       'blood_group'=>'AB+','allergies'=>null],
            ['first_name'=>'Michael', 'last_name'=>'Brown',    'dob'=>'1982-09-14','gender'=>'male',  'phone'=>'+1-555-301-0005','email'=>null,                      'blood_group'=>'A-','allergies'=>null],
            ['first_name'=>'Jennifer','last_name'=>'Wilson',   'dob'=>'1993-12-03','gender'=>'female','phone'=>'+1-555-301-0006','email'=>'jenny.w@email.com',       'blood_group'=>'O-','allergies'=>'Aspirin'],
            ['first_name'=>'David',   'last_name'=>'Martinez', 'dob'=>'1970-04-25','gender'=>'male',  'phone'=>'+1-555-301-0007','email'=>'david.m@email.com',       'blood_group'=>'B-','allergies'=>null],
            ['first_name'=>'Lisa',    'last_name'=>'Anderson', 'dob'=>'1988-08-17','gender'=>'female','phone'=>'+1-555-301-0008','email'=>'lisa.a@email.com',        'blood_group'=>'O+','allergies'=>null],
            ['first_name'=>'James',   'last_name'=>'Taylor',   'dob'=>'2001-01-20','gender'=>'male',  'phone'=>'+1-555-301-0009','email'=>null,                      'blood_group'=>'A+','allergies'=>null],
            ['first_name'=>'Sophie',  'last_name'=>'White',    'dob'=>'1998-06-11','gender'=>'female','phone'=>'+1-555-301-0010','email'=>'sophie.w@email.com',      'blood_group'=>'AB-','allergies'=>'Codeine'],
        ];

        foreach ($patients as $p) {
            Patient::firstOrCreate(
                ['phone' => $p['phone']],
                [
                    'first_name'      => $p['first_name'],
                    'last_name'       => $p['last_name'],
                    'date_of_birth'   => $p['dob'],
                    'gender'          => $p['gender'],
                    'email'           => $p['email'],
                    'blood_group'     => $p['blood_group'],
                    'allergies'       => $p['allergies'],
                    'address'         => fake()->address(),
                    'medical_history' => fake()->optional(0.6)->sentence(),
                ]
            );
        }
    }
}
