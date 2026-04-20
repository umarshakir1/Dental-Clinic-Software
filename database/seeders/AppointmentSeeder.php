<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Treatment;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $doctors  = Doctor::all();
        $patients = Patient::all();

        if ($doctors->isEmpty() || $patients->isEmpty()) return;

        $statuses = ['pending', 'confirmed', 'completed', 'cancelled'];
        $reasons  = [
            'Tooth pain and sensitivity',
            'Routine checkup and cleaning',
            'Broken tooth',
            'Gum bleeding',
            'Wisdom tooth consultation',
            'Teeth whitening consultation',
            'Follow-up visit',
            'Orthodontic consultation',
        ];

        $usedSlots = [];

        for ($i = 0; $i < 30; $i++) {
            $doctor  = $doctors->random();
            $patient = $patients->random();
            $date    = now()->subDays(rand(0, 60))->format('Y-m-d');
            $hour    = rand(9, 16);
            $minute  = rand(0, 1) ? '00' : '30';
            $time    = sprintf('%02d:%s:00', $hour, $minute);
            $key     = "{$doctor->id}_{$date}_{$time}";

            if (isset($usedSlots[$key])) continue;
            $usedSlots[$key] = true;

            $status = $statuses[array_rand($statuses)];
            if (strtotime($date) > time()) $status = in_array($status, ['completed']) ? 'pending' : $status;

            $appointment = Appointment::create([
                'patient_id'       => $patient->id,
                'doctor_id'        => $doctor->id,
                'appointment_date' => $date,
                'appointment_time' => $time,
                'duration_minutes' => 30,
                'status'           => $status,
                'reason'           => $reasons[array_rand($reasons)],
            ]);

            if ($status === 'completed') {
                $this->createPrescription($appointment);
                $this->createInvoice($appointment);
            }
        }
    }

    private function createPrescription(Appointment $appointment): void
    {
        $prescription = Prescription::create([
            'appointment_id' => $appointment->id,
            'patient_id'     => $appointment->patient_id,
            'doctor_id'      => $appointment->doctor_id,
            'prescribed_at'  => $appointment->appointment_date,
            'notes'          => 'Take medicines as prescribed. Follow up in 2 weeks.',
        ]);

        $medicines = [
            ['medicine_name' => 'Amoxicillin',  'dosage' => '500mg', 'frequency' => 'Twice daily', 'duration' => '7 days'],
            ['medicine_name' => 'Ibuprofen',    'dosage' => '400mg', 'frequency' => 'Three times daily', 'duration' => '5 days'],
            ['medicine_name' => 'Chlorhexidine Mouthwash', 'dosage' => '10ml', 'frequency' => 'Twice daily', 'duration' => '10 days'],
        ];

        $count = rand(1, 3);
        for ($j = 0; $j < $count; $j++) {
            $med = $medicines[$j];
            $prescription->items()->create([
                'medicine_name' => $med['medicine_name'],
                'dosage'        => $med['dosage'],
                'frequency'     => $med['frequency'],
                'duration'      => $med['duration'],
                'instructions'  => 'Take after meals',
            ]);
        }
    }

    private function createInvoice(Appointment $appointment): void
    {
        $treatment = Treatment::inRandomOrder()->first();
        $fee       = $appointment->doctor->consultation_fee;
        $subtotal  = $fee + ($treatment ? $treatment->cost : 0);

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'patient_id'     => $appointment->patient_id,
            'appointment_id' => $appointment->id,
            'subtotal'       => $subtotal,
            'discount'       => 0,
            'tax'            => 0,
            'total'          => $subtotal,
            'status'         => rand(0, 1) ? 'paid' : 'unpaid',
            'payment_method' => ['cash', 'card', 'online'][rand(0, 2)],
            'payment_date'   => $appointment->appointment_date,
        ]);

        $invoice->items()->create([
            'description' => 'Consultation Fee',
            'quantity'    => 1,
            'unit_price'  => $fee,
            'total'       => $fee,
        ]);

        if ($treatment) {
            $invoice->items()->create([
                'treatment_id' => $treatment->id,
                'description'  => $treatment->name,
                'quantity'     => 1,
                'unit_price'   => $treatment->cost,
                'total'        => $treatment->cost,
            ]);
        }
    }
}
