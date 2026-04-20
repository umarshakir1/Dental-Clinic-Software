<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'appointment_id'          => 'required|exists:appointments,id',
            'notes'                   => 'nullable|string',
            'prescribed_at'           => 'required|date',
            'items'                   => 'required|array|min:1',
            'items.*.medicine_name'   => 'required|string|max:255',
            'items.*.dosage'          => 'required|string|max:255',
            'items.*.frequency'       => 'required|string|max:255',
            'items.*.duration'        => 'required|string|max:255',
            'items.*.instructions'    => 'nullable|string',
        ];
    }
}
