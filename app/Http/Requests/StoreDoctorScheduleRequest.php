<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorScheduleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'schedules'                  => 'required|array|min:1',
            'schedules.*.day_of_week'    => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
            'schedules.*.start_time'     => 'required|date_format:H:i',
            'schedules.*.end_time'       => 'required|date_format:H:i|after:schedules.*.start_time',
            'schedules.*.slot_duration'  => 'required|integer|min:10|max:120',
            'schedules.*.is_available'   => 'boolean',
        ];
    }
}
