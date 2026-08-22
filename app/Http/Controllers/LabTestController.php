<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use App\Models\LabTestResult;
use App\Models\Patient;
use App\Models\MedicalRecord;
use App\Models\Notification;
use Illuminate\Http\Request;

class LabTestController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $type   = $request->input('type');

        $labTests = LabTest::with(['patient', 'requestedBy', 'processedBy'])
            ->when($search, function ($q) use ($search) {
                $q->whereHas('patient', function ($q2) use ($search) {
                    $q2->where('full_name', 'like', "%$search%")
                       ->orWhere('patient_id', 'like', "%$search%");
                })->orWhere('test_name', 'like', "%$search%");
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($type, fn($q) => $q->where('test_type', $type))
            ->latest()->paginate(10);

        return view('lab-tests.index', compact('labTests', 'search', 'status', 'type'));
    }

    public function create(Request $request)
    {
        $patients = Patient::where('status', 'Active')->get();
        $selectedPatient = $request->patient_id
            ? Patient::find($request->patient_id) : null;
        $selectedRecord = $request->medical_record_id
            ? MedicalRecord::find($request->medical_record_id) : null;
        $testPanels = LabTest::getTestPanels();
        return view('lab-tests.create', compact('patients', 'selectedPatient', 'selectedRecord', 'testPanels'));
    }

public function store(Request $request)
{
    $request->validate([
        'patient_id'        => 'required|exists:patients,id',
        'test_type'         => 'required|string',
        'test_name'         => 'required|string',
        'requested_date'    => 'required|date',
        'clinical_notes'    => 'nullable|string',
        'medical_record_id' => 'nullable|exists:medical_records,id',
    ]);

    $labTest = LabTest::create([
        'patient_id'        => $request->patient_id,
        'medical_record_id' => $request->medical_record_id ?: null,
        'requested_by'      => auth()->id(),
        'test_type'         => $request->test_type,
        'test_name'         => $request->test_name,
        'clinical_notes'    => $request->clinical_notes,
        'requested_date'    => $request->requested_date,
        'status'            => 'Pending',
    ]);

    // Auto-create default parameters
    $defaultParams = LabTest::getDefaultParameters($request->test_name);
    foreach ($defaultParams as $param) {
        LabTestResult::create([
            'lab_test_id'     => $labTest->id,
            'parameter'       => $param['parameter'],
            'value'           => '',
            'unit'            => $param['unit'],
            'reference_range' => $param['reference_range'],
            'status'          => 'Normal',
        ]);
    }

    // Redirect back to EMR if came from EMR
    if ($request->medical_record_id) {
        return redirect()->route('medical-records.show', $request->medical_record_id)
            ->with('success', 'Lab test requested! Nurse will fill in results.');
    }

    return redirect()->route('lab-tests.show', $labTest)
        ->with('success', 'Lab test requested successfully!');
}

    public function show(LabTest $labTest)
    {
        $labTest->load(['patient', 'requestedBy', 'processedBy', 'results', 'medicalRecord']);
        return view('lab-tests.show', compact('labTest'));
    }

    // Nurse/Lab fills in results
    public function fillResults(Request $request, LabTest $labTest)
    {
        $request->validate([
            'results'             => 'required|array',
            'results.*.value'     => 'nullable|string',
            'results.*.status'    => 'required|in:Normal,High,Low,Critical',
        ]);

        foreach ($request->results as $resultId => $data) {
            LabTestResult::where('id', $resultId)->update([
                'value'  => $data['value'] ?? '',
                'status' => $data['status'],
            ]);
        }

        // Add extra parameters if any
        if ($request->extra_params) {
            foreach ($request->extra_params as $extra) {
                if (!empty($extra['parameter']) && !empty($extra['value'])) {
                    LabTestResult::create([
                        'lab_test_id'     => $labTest->id,
                        'parameter'       => $extra['parameter'],
                        'value'           => $extra['value'],
                        'unit'            => $extra['unit'] ?? '',
                        'reference_range' => $extra['reference_range'] ?? '',
                        'status'          => $extra['status'] ?? 'Normal',
                    ]);
                }
            }
        }

        $labTest->update([
            'status'         => 'Completed',
            'processed_by'   => auth()->id(),
            'completed_date' => today(),
        ]);

        Notification::create([
            'user_id' => $labTest->requested_by,
            'title'   => 'Lab Result Ready',
            'message' => "{$labTest->test_name} results for {$labTest->patient->full_name} are ready.",
            'type'    => 'System',
        ]);

        return redirect()->route('lab-tests.show', $labTest)
            ->with('success', 'Lab results saved successfully!');
    }

    public function destroy(LabTest $labTest)
    {
        $labTest->delete();
        return redirect()->route('lab-tests.index')
            ->with('success', 'Lab test deleted.');
    }

    // API: get test names by type (for dynamic dropdown)
    public function getTestNames(Request $request)
    {
        $panels = LabTest::getTestPanels();
        $tests = $panels[$request->type] ?? [];
        return response()->json($tests);
    }

    // API: get default parameters by test name
    public function getParameters(Request $request)
    {
        $params = LabTest::getDefaultParameters($request->test_name);
        return response()->json($params);
    }
}