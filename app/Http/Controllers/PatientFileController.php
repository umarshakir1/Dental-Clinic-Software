<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientFileRequest;
use App\Models\Patient;
use App\Models\PatientFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PatientFileController extends Controller
{
    public function index(Patient $patient)
    {
        $files = $patient->files()->with('uploader')->latest()->get();
        return view('patients.files', compact('patient', 'files'));
    }

    public function store(StorePatientFileRequest $request)
    {
        $file     = $request->file('file');
        $path     = $file->store('patient-files/' . $request->patient_id, 'local');

        PatientFile::create([
            'patient_id'  => $request->patient_id,
            'uploaded_by' => Auth::id(),
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'file_type'   => $request->file_type,
            'file_size'   => $file->getSize(),
            'description' => $request->description,
        ]);

        return back()->with('success', 'File uploaded successfully.');
    }

    public function download(PatientFile $file)
    {
        return Storage::disk('local')->download($file->file_path, $file->file_name);
    }

    public function destroy(PatientFile $file)
    {
        Storage::disk('local')->delete($file->file_path);
        $file->delete();
        return back()->with('success', 'File deleted.');
    }
}
