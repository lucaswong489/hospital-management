<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $type   = $request->input('type');

        $patients = Patient::when($search, function ($query) use ($search) {
                $query->where('full_name', 'like', "%$search%")
                      ->orWhere('patient_id', 'like', "%$search%")
                      ->orWhere('ic_number', 'like', "%$search%")
                      ->orWhere('phone', 'like', "%$search%");
            })
            ->when($type, function ($query) use ($type) {
                $query->where('patient_type', $type);
            })
            ->latest()->paginate(10);

        return view('patients.index', compact('patients', 'search'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name'      => 'required|string|max:255',
            'ic_number'      => ['required', Rule::unique('patients')->whereNull('deleted_at')],
            'gender'         => 'required|in:Male,Female',
            'date_of_birth'  => 'required|date',
            'phone'          => ['required', Rule::unique('patients')->whereNull('deleted_at')],
            'email'          => 'nullable|email',
            'address'        => 'nullable|string',
            'blood_type'     => 'nullable|string',
            'emergency_contact_name'  => 'nullable|string',
            'emergency_contact_phone' => 'nullable|string',
            'insurance_provider'      => 'nullable|string',
            'insurance_number'        => 'nullable|string',
            'patient_type'   => 'nullable|in:Outpatient,Inpatient',
            'admission_date' => 'nullable|date',
            'discharge_date' => 'nullable|date',
            'ward'           => 'nullable|string',
            'bed_number'     => 'nullable|string',
        ]);

        // Auto generate Patient ID
        $count = Patient::withTrashed()->count();
        $newNumber = $count + 1;
        while (Patient::withTrashed()->where('patient_id', 'P' . str_pad($newNumber, 4, '0', STR_PAD_LEFT))->exists()) {
            $newNumber++;
        }
        $newId = 'P' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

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
            'full_name'     => 'required|string|max:255',
            'ic_number'     => ['required', Rule::unique('patients')->whereNull('deleted_at')->ignore($patient->id)],
            'gender'        => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'phone'         => ['required', Rule::unique('patients')->whereNull('deleted_at')->ignore($patient->id)],
            'email'         => 'nullable|email',
            'patient_type'  => 'nullable|in:Outpatient,Inpatient',
            'admission_date'=> 'nullable|date',
            'discharge_date'=> 'nullable|date',
            'ward'          => 'nullable|string',
            'bed_number'    => 'nullable|string',
        ]);

        // Clear inpatient fields if switched to outpatient
        if ($request->patient_type === 'Outpatient') {
            $patient->update(array_merge($request->all(), [
                'admission_date' => null,
                'discharge_date' => null,
                'ward'           => null,
                'bed_number'     => null,
            ]));
        } else {
            $patient->update($request->all());
        }

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully!');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $patients = Patient::where('status', 'Active')
            ->where(function ($q) use ($query) {
                $q->where('full_name', 'like', "%$query%")
                  ->orWhere('patient_id', 'like', "%$query%")
                  ->orWhere('phone', 'like', "%$query%")
                  ->orWhere('ic_number', 'like', "%$query%");
            })
            ->select('id', 'full_name', 'patient_id', 'phone', 'patient_type')
            ->limit(8)
            ->get();

        return response()->json($patients);
    }
}