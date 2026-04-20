<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'date_of_birth'     => 'required|date|before:today',
            'age'               => 'nullable|integer|min:1|max:120',
            'gender'            => 'required|in:male,female,other',
            'phone'             => 'required|string|max:20',
            'email'             => 'nullable|email|max:255',
            'address'           => 'nullable|string',
            'blood_group'       => 'nullable|string|max:10',
            'medical_history'   => 'nullable|string',
            'allergies'         => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
        ];
    }
}
