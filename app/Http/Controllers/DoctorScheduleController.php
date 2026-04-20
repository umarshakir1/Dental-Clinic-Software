<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorScheduleRequest;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorScheduleController extends Controller
{
    public function index(Doctor $doctor)
    {
        $doctor->load('schedules');
        return view('doctors.schedules', compact('doctor'));
    }

    public function store(StoreDoctorScheduleRequest $request, Doctor $doctor)
    {
        $doctor->schedules()->delete();

        foreach ($request->schedules as $schedule) {
            $doctor->schedules()->create($schedule);
        }

        return redirect()->route('doctors.show', $doctor)->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Doctor $doctor, DoctorSchedule $schedule)
    {
        $schedule->delete();
        return back()->with('success', 'Schedule slot removed.');
    }
}
