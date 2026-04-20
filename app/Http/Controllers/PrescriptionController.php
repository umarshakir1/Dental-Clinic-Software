<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrescriptionRequest;
use App\Models\Appointment;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PrescriptionController extends Controller
{
    public function index()
    {
        $user  = Auth::user();
        $query = Prescription::with(['patient', 'doctor.user', 'appointment']);
        if ($user->hasRole('doctor')) {
            $query->where('doctor_id', $user->doctor->id);
        }
        $prescriptions = $query->latest()->paginate(15);
        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $appointments = Appointment::with(['patient', 'doctor.user'])
            ->where('status', 'confirmed')
            ->doesntHave('prescription')
            ->orderByDesc('appointment_date')
            ->get();
        return view('prescriptions.create', compact('appointments'));
    }

    public function store(StorePrescriptionRequest $request)
    {
        $appointment = Appointment::findOrFail($request->appointment_id);

        $prescription = Prescription::create([
            'appointment_id' => $appointment->id,
            'patient_id'     => $appointment->patient_id,
            'doctor_id'      => $appointment->doctor_id,
            'notes'          => $request->notes,
            'prescribed_at'  => $request->prescribed_at,
        ]);

        foreach ($request->items as $item) {
            $prescription->items()->create($item);
        }

        $appointment->update(['status' => 'completed']);

        return redirect()->route('prescriptions.show', $prescription)->with('success', 'Prescription created successfully.');
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['patient', 'doctor.user', 'items', 'appointment']);
        return view('prescriptions.show', compact('prescription'));
    }

    public function download(Prescription $prescription)
    {
        $prescription->load(['patient', 'doctor.user', 'items', 'appointment']);
        $pdf = Pdf::loadView('prescriptions.pdf', compact('prescription'));
        return $pdf->download('prescription-' . $prescription->id . '.pdf');
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return redirect()->route('prescriptions.index')->with('success', 'Prescription deleted.');
    }
}
