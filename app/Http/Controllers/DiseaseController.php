<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDiseaseRequest;
use App\Models\Disease;

class DiseaseController extends Controller
{
    public function index()
    {
        $diseases = Disease::withCount('treatments')->latest()->paginate(15);
        return view('diseases.index', compact('diseases'));
    }

    public function create()
    {
        return view('diseases.create');
    }

    public function store(StoreDiseaseRequest $request)
    {
        Disease::create($request->validated());
        return redirect()->route('diseases.index')->with('success', 'Disease created successfully.');
    }

    public function show(Disease $disease)
    {
        $disease->load('treatments');
        return view('diseases.show', compact('disease'));
    }

    public function edit(Disease $disease)
    {
        return view('diseases.edit', compact('disease'));
    }

    public function update(StoreDiseaseRequest $request, Disease $disease)
    {
        $disease->update($request->validated());
        return redirect()->route('diseases.index')->with('success', 'Disease updated successfully.');
    }

    public function destroy(Disease $disease)
    {
        $disease->delete();
        return redirect()->route('diseases.index')->with('success', 'Disease deleted.');
    }
}
