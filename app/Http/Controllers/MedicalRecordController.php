<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $records = MedicalRecord::with(['patient', 'doctor'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('patient', function ($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")
                      ->orWhere('patient_id', 'like', "%$search%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('medical-records.index', compact('records', 'search'));
    }

    public function create(Request $request)
    {
        $patients = Patient::where('status', 'Active')->get();
        $selectedPatient = $request->input('patient_id')
            ? Patient::find($request->input('patient_id'))
            : null;
        return view('medical-records.create', compact('patients', 'selectedPatient'));
    }

public function store(Request $request)
{
    $request->validate([
        'patient_id'     => 'required|exists:patients,id',
        'visit_date'     => 'required|date',
        'symptoms'       => 'required|string',
        'diagnosis'      => 'required|string',
        'treatment_plan' => 'nullable|string',
        'doctor_notes'   => 'nullable|string',
        'status'         => 'required|in:Active,Resolved,Follow-up',
    ]);

    $record = MedicalRecord::create(array_merge($request->all(), [
        'user_id' => auth()->id(),
    ]));

    // Save & Add Prescription
    if ($request->action === 'with_prescription') {
        return redirect()->route('prescriptions.create', ['medical_record_id' => $record->id])
            ->with('success', 'Medical record saved! Now add prescription.');
    }

    return redirect()->route('medical-records.index')
        ->with('success', 'Medical record created successfully!');
}

public function show(MedicalRecord $medicalRecord)
{
    $medicalRecord->load(['patient', 'doctor', 'prescriptions.items.medicine', 'labTests.requestedBy']);
    return view('medical-records.show', compact('medicalRecord'));
}

public function edit(MedicalRecord $medicalRecord)
{
    $patients = Patient::where('status', 'Active')->get();
    $medicalRecord->load('prescriptions');
    return view('medical-records.edit', compact('medicalRecord', 'patients'));
}

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $request->validate([
            'patient_id'     => 'required|exists:patients,id',
            'visit_date'     => 'required|date',
            'symptoms'       => 'required|string',
            'diagnosis'      => 'required|string',
            'treatment_plan' => 'nullable|string',
            'doctor_notes'   => 'nullable|string',
            'status'         => 'required|in:Active,Resolved,Follow-up',
        ]);

        $medicalRecord->update($request->all());

        return redirect()->route('medical-records.index')
            ->with('success', 'Medical record updated successfully!');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->route('medical-records.index')
            ->with('success', 'Medical record deleted successfully!');
    }

    // View all records for a specific patient
    public function patientHistory($patientId)
    {
        $patient = Patient::findOrFail($patientId);
        $records = MedicalRecord::with('doctor')
            ->where('patient_id', $patientId)
            ->latest()
            ->get();
        return view('medical-records.history', compact('patient', 'records'));
    }
}