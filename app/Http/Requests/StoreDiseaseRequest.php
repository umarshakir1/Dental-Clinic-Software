<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiseaseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('disease')?->id;
        return [
            'name'        => "required|string|max:255|unique:diseases,name,{$id}",
            'description' => 'nullable|string',
            'category'    => 'nullable|string|max:255',
        ];
    }
}
