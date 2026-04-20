<?php

namespace App\Http\Controllers;

use App\Models\ConsentForm;
use App\Models\Patient;
use App\Models\PatientConsentForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsentFormController extends Controller
{
    public function index()
    {
        $forms = ConsentForm::withCount('patientConsentForms')->latest()->paginate(15);
        return view('consent-forms.index', compact('forms'));
    }

    public function create()
    {
        return view('consent-forms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'body'        => 'required|string',
            'is_active'   => 'boolean',
        ]);

        ConsentForm::create([
            'title'       => $request->title,
            'description' => $request->description,
            'body'        => $request->body,
            'is_active'   => $request->boolean('is_active', true),
            'created_by'  => Auth::id(),
        ]);

        return redirect()->route('consent-forms.index')->with('success', 'Consent form created.');
    }

    public function show(ConsentForm $consentForm)
    {
        $consentForm->load(['patientConsentForms.patient', 'patientConsentForms.assignedBy']);
        $patients = Patient::orderBy('first_name')->get();
        return view('consent-forms.show', compact('consentForm', 'patients'));
    }

    public function edit(ConsentForm $consentForm)
    {
        return view('consent-forms.edit', compact('consentForm'));
    }

    public function update(Request $request, ConsentForm $consentForm)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'body'        => 'required|string',
            'is_active'   => 'boolean',
        ]);

        $consentForm->update([
            'title'       => $request->title,
            'description' => $request->description,
            'body'        => $request->body,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('consent-forms.show', $consentForm)->with('success', 'Consent form updated.');
    }

    public function destroy(ConsentForm $consentForm)
    {
        $consentForm->delete();
        return redirect()->route('consent-forms.index')->with('success', 'Consent form deleted.');
    }

    public function assign(Request $request, ConsentForm $consentForm)
    {
        $request->validate(['patient_id' => 'required|exists:patients,id']);

        $exists = PatientConsentForm::where('consent_form_id', $consentForm->id)
            ->where('patient_id', $request->patient_id)->exists();

        if ($exists) {
            return back()->with('error', 'This form is already assigned to the patient.');
        }

        PatientConsentForm::create([
            'consent_form_id' => $consentForm->id,
            'patient_id'      => $request->patient_id,
            'assigned_by'     => Auth::id(),
            'status'          => 'pending',
        ]);

        return back()->with('success', 'Form assigned to patient.');
    }

    public function signPage(PatientConsentForm $patientConsentForm)
    {
        $patientConsentForm->load(['consentForm', 'patient']);
        return view('consent-forms.sign', compact('patientConsentForm'));
    }

    public function sign(Request $request, PatientConsentForm $patientConsentForm)
    {
        $request->validate([
            'signature_data' => 'required|string',
        ]);

        $patientConsentForm->update([
            'status'         => 'signed',
            'signature_data' => $request->signature_data,
            'signed_at'      => now(),
        ]);

        return redirect()->route('consent-forms.show', $patientConsentForm->consent_form_id)
            ->with('success', 'Consent form signed successfully.');
    }

    public function decline(PatientConsentForm $patientConsentForm)
    {
        $patientConsentForm->update(['status' => 'declined']);
        return back()->with('success', 'Form marked as declined.');
    }
}
