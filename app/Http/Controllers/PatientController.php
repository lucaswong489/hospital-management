<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $patients = Patient::when($search, function ($query) use ($search) {
            $query->where('full_name', 'like', "%$search%")
                  ->orWhere('patient_id', 'like', "%$search%")
                  ->orWhere('ic_number', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%");
        })->latest()->paginate(10);

        return view('patients.index', compact('patients', 'search'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name'   => 'required|string|max:255',
            'ic_number' => ['required', Rule::unique('patients')->whereNull('deleted_at')],
            'gender'      => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'phone'     => ['required', Rule::unique('patients')->whereNull('deleted_at')],
            'email'       => 'nullable|email',
            'address'     => 'nullable|string',
            'blood_type'  => 'nullable|string',
            'emergency_contact_name'  => 'nullable|string',
            'emergency_contact_phone' => 'nullable|string',
            'insurance_provider' => 'nullable|string',
            'insurance_number'   => 'nullable|string',
        ]);

        // Auto generate Patient ID
        $lastPatient = Patient::withTrashed()->orderBy('id', 'desc')->first();
        $newId = $lastPatient ? 'P' . str_pad($lastPatient->id + 1, 4, '0', STR_PAD_LEFT) : 'P0001';

        Patient::create(array_merge($request->all(), ['patient_id' => $newId]));

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully!');
    }

    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'full_name'   => 'required|string|max:255',
            'ic_number' => ['required', Rule::unique('patients')->whereNull('deleted_at')->ignore($patient->id)],
            'gender'      => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'phone'     => ['required', Rule::unique('patients')->whereNull('deleted_at')->ignore($patient->id)],
            'email'       => 'nullable|email',
        ]);

        $patient->update($request->all());

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully!');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully!');
    }
}