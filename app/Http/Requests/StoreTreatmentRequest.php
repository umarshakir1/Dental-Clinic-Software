<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTreatmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'disease_id'       => 'required|exists:diseases,id',
            'name'             => 'required|string|max:255',
            'description'      => 'nullable|string',
            'cost'             => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
        ];
    }
}
