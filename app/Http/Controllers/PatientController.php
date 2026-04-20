<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $user        = Auth::user();
        $isDoctor    = $user->hasRole('doctor');
        $doctorModel = $isDoctor ? $user->doctor : null;

        $patients = Patient::query()
            ->with([
                'doctors' => fn($q) => $q->withPivot('treatment_type', 'is_primary'),
                'appointments' => fn($q) => $q->latest('appointment_date')->limit(1),
            ])
            ->search($request->q)
            ->filterGender($request->gender)
            ->filterDoctor($isDoctor ? $doctorModel?->id : $request->doctor_id)
            ->filterTreatmentType($request->treatment_type)
            ->filterAgeRange($request->age_min, $request->age_max)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $doctors        = Doctor::with('user')->where('is_active', true)->get();
        $treatmentTypes = \DB::table('doctor_patient')->whereNotNull('treatment_type')->distinct()->pluck('treatment_type');
        $activeFilters  = array_filter($request->only(['q','gender','doctor_id','treatment_type','age_min','age_max']));
        $selectedDoctor = $request->doctor_id ? $doctors->firstWhere('id', $request->doctor_id) : null;

        return view('patients.index', compact('patients', 'doctors', 'treatmentTypes', 'activeFilters', 'selectedDoctor', 'isDoctor'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        Patient::create($request->validated());
        return redirect()->route('patients.index')->with('success', 'Patient registered successfully.');
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'appointments.doctor.user',
            'prescriptions.doctor.user',
            'prescriptions.items',
            'invoices',
            'files',
            'treatments.disease',
            'doctors.user',
        ]);
        $allDoctors = Doctor::with('user')->where('is_active', true)->get();
        return view('patients.show', compact('patient', 'allDoctors'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());
        return redirect()->route('patients.show', $patient)->with('success', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    }

    public function assignDoctor(Request $request, Patient $patient)
    {
        $request->validate([
            'doctor_id'      => 'required|exists:doctors,id',
            'treatment_type' => 'nullable|string|max:100',
            'is_primary'     => 'boolean',
        ]);

        $patient->doctors()->syncWithoutDetaching([
            $request->doctor_id => [
                'treatment_type' => $request->treatment_type,
                'is_primary'     => $request->boolean('is_primary'),
                'assigned_at'    => now(),
            ],
        ]);

        return back()->with('success', 'Doctor assigned successfully.');
    }

    public function removeDoctor(Patient $patient, Doctor $doctor)
    {
        $patient->doctors()->detach($doctor->id);
        return back()->with('success', 'Doctor removed.');
    }
}
