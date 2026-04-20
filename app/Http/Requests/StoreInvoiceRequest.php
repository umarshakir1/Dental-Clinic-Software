<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'patient_id'              => 'required|exists:patients,id',
            'appointment_id'          => 'nullable|exists:appointments,id',
            'discount'                => 'nullable|numeric|min:0',
            'tax'                     => 'nullable|numeric|min:0',
            'payment_method'          => 'nullable|in:cash,card,online',
            'notes'                   => 'nullable|string',
            'items'                   => 'required|array|min:1',
            'items.*.description'     => 'required|string|max:255',
            'items.*.treatment_id'    => 'nullable|exists:treatments,id',
            'items.*.quantity'        => 'required|integer|min:1',
            'items.*.unit_price'      => 'required|numeric|min:0',
        ];
    }
}
