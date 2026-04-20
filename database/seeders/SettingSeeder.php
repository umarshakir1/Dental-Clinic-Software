<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'clinic_name'     => 'BrightSmile Dental Clinic',
            'clinic_email'    => 'info@brightsmile.com',
            'clinic_phone'    => '+1 (555) 123-4567',
            'clinic_address'  => '123 Dental Avenue, Suite 100, New York, NY 10001',
            'clinic_hours'    => 'Mon-Fri: 9:00 AM - 6:00 PM | Sat: 9:00 AM - 2:00 PM',
            'currency'        => 'USD',
            'currency_symbol' => '$',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
