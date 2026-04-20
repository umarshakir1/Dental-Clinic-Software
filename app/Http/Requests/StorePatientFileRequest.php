<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientFileRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'patient_id'  => 'required|exists:patients,id',
            'file'        => 'required|file|max:10240|mimes:jpg,jpeg,png,pdf,dcm',
            'file_type'   => 'required|in:xray,report,image,other',
            'description' => 'nullable|string|max:500',
        ];
    }
}
