<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTreatmentRequest;
use App\Models\Disease;
use App\Models\Treatment;

class TreatmentController extends Controller
{
    public function index()
    {
        $treatments = Treatment::with('disease')->latest()->paginate(15);
        return view('treatments.index', compact('treatments'));
    }

    public function create()
    {
        $diseases = Disease::orderBy('name')->get();
        return view('treatments.create', compact('diseases'));
    }

    public function store(StoreTreatmentRequest $request)
    {
        Treatment::create($request->validated());
        return redirect()->route('treatments.index')->with('success', 'Treatment created successfully.');
    }

    public function show(Treatment $treatment)
    {
        $treatment->load('disease', 'patients');
        return view('treatments.show', compact('treatment'));
    }

    public function edit(Treatment $treatment)
    {
        $diseases = Disease::orderBy('name')->get();
        return view('treatments.edit', compact('treatment', 'diseases'));
    }

    public function update(StoreTreatmentRequest $request, Treatment $treatment)
    {
        $treatment->update($request->validated());
        return redirect()->route('treatments.index')->with('success', 'Treatment updated successfully.');
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->delete();
        return redirect()->route('treatments.index')->with('success', 'Treatment deleted.');
    }
}
