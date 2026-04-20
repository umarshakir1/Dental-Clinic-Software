<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = Appointment::with(['patient', 'doctor.user'])
            ->search($request->q)
            ->filterStatus($request->status)
            ->filterVisitType($request->visit_type)
            ->filterDoctor($request->doctor_id)
            ->filterDateRange($request->date_from, $request->date_to);

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->date);
        }
        if ($user->hasRole('doctor')) {
            $query->where('doctor_id', $user->doctor->id);
        }

        $appointments  = $query->orderBy('appointment_date', 'desc')->orderBy('appointment_time', 'desc')->paginate(15)->withQueryString();
        $doctors       = Doctor::with('user')->where('is_active', true)->get();
        $activeFilters = array_filter($request->only(['q','status','visit_type','doctor_id','date_from','date_to','date']));

        return view('appointments.index', compact('appointments', 'doctors', 'activeFilters'));
    }

    public function calendar()
    {
        $user   = Auth::user();
        $query  = Appointment::with(['patient', 'doctor.user']);
        if ($user->hasRole('doctor')) {
            $query->where('doctor_id', $user->doctor->id);
        }
        $appointments = $query->get()->map(function ($a) {
            return [
                'id'    => $a->id,
                'title' => $a->patient->full_name . ' — ' . $a->doctor->user->name,
                'start' => $a->appointment_date->format('Y-m-d') . 'T' . $a->appointment_time,
                'end'   => $a->appointment_date->format('Y-m-d') . 'T' . date('H:i', strtotime($a->appointment_time) + $a->duration_minutes * 60),
                'color' => match($a->status) {
                    'confirmed'  => '#10b981',
                    'completed'  => '#6366f1',
                    'cancelled'  => '#ef4444',
                    default      => '#f59e0b',
                },
                'url'   => route('appointments.show', $a->id),
            ];
        });

        return view('appointments.calendar', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors  = Doctor::with('user')->where('is_active', true)->get();
        return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(StoreAppointmentRequest $request)
    {
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->where('status', '!=', 'cancelled')
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['appointment_time' => 'This time slot is already booked for the selected doctor.']);
        }

        Appointment::create($request->validated());
        return redirect()->route('appointments.index')->with('success', 'Appointment booked successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor.user', 'prescription.items', 'invoice.items']);
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors  = Doctor::with('user')->where('is_active', true)->get();
        return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        $exists = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $appointment->id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors(['appointment_time' => 'This time slot is already booked for the selected doctor.']);
        }

        $appointment->update($request->validated());
        return redirect()->route('appointments.show', $appointment)->with('success', 'Appointment updated successfully.');
    }

    public function walkIn(Request $request)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'reason'           => 'nullable|string|max:500',
        ]);

        $time = now()->format('H:i:s');

        Appointment::create([
            'patient_id'       => $request->patient_id,
            'doctor_id'        => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $time,
            'duration_minutes' => 30,
            'status'           => 'confirmed',
            'visit_type'       => 'walk_in',
            'checked_in_at'    => now(),
            'reason'           => $request->reason ?? 'Walk-in visit',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Walk-in patient checked in successfully.');
    }

    public function cancel(Appointment $appointment)
    {
        $appointment->update([
            'status'       => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => Auth::id(),
        ]);
        return back()->with('success', 'Appointment cancelled.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted.');
    }

    public function getSlots(Request $request)
    {
        $request->validate(['doctor_id' => 'required', 'date' => 'required|date']);

        $booked = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('status', '!=', 'cancelled')
            ->pluck('appointment_time')
            ->map(fn($t) => substr($t, 0, 5))
            ->toArray();

        $dayName  = date('l', strtotime($request->date));
        $schedule = \App\Models\DoctorSchedule::where('doctor_id', $request->doctor_id)
            ->where('day_of_week', $dayName)
            ->where('is_available', true)
            ->first();

        if (!$schedule) return response()->json([]);

        $slots = [];
        $start = strtotime($schedule->start_time);
        $end   = strtotime($schedule->end_time);
        while ($start < $end) {
            $slot = date('H:i', $start);
            $slots[] = ['time' => $slot, 'available' => !in_array($slot, $booked)];
            $start += $schedule->slot_duration * 60;
        }

        return response()->json($slots);
    }
}
