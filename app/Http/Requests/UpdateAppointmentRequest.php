<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'duration_minutes' => 'nullable|integer|min:10|max:240',
            'status'           => 'required|in:pending,confirmed,completed,cancelled',
            'reason'           => 'nullable|string|max:1000',
            'notes'            => 'nullable|string|max:1000',
        ];
    }
}
