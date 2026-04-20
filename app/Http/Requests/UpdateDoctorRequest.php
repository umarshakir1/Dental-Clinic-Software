<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $doctor = $this->route('doctor');
        $userId = $doctor?->user_id;

        return [
            'name'             => 'required|string|max:255',
            'email'            => "required|email|unique:users,email,{$userId}",
            'specialization'   => 'required|string|max:255',
            'phone'            => 'nullable|string|max:20',
            'bio'              => 'nullable|string',
            'profile_image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'experience_years' => 'nullable|integer|min:0',
            'consultation_fee' => 'nullable|numeric|min:0',
            'is_active'        => 'boolean',
        ];
    }
}
