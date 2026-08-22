<?php

namespace App\Http\Controllers;

use App\Models\Vital;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;

class VitalController extends Controller
{
    // Show form to record vitals for an appointment
    public function create(Request $request)
    {
        $appointment = Appointment::with(['patient', 'doctor'])->findOrFail($request->appointment_id);
        $existingVital = Vital::where('appointment_id', $appointment->id)->first();
        return view('vitals.create', compact('appointment', 'existingVital'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'               => 'required|exists:patients,id',
            'appointment_id'           => 'required|exists:appointments,id',
            'blood_pressure_systolic'  => 'nullable|numeric',
            'blood_pressure_diastolic' => 'nullable|numeric',
            'temperature'              => 'nullable|numeric',
            'heart_rate'               => 'nullable|integer',
            'weight'                   => 'nullable|numeric',
            'height'                   => 'nullable|numeric',
            'oxygen_saturation'        => 'nullable|integer|min:0|max:100',
            'notes'                    => 'nullable|string',
        ]);

        // Calculate BMI
        $bmi = Vital::calculateBMI($request->weight, $request->height);

        // Create or update vital
        Vital::updateOrCreate(
            ['appointment_id' => $request->appointment_id],
            array_merge($request->all(), [
                'recorded_by' => auth()->id(),
                'bmi'         => $bmi,
                'status'      => 'Ready for Doctor',
            ])
        );

        // Update appointment status to Confirmed
        Appointment::find($request->appointment_id)->update(['status' => 'Confirmed']);

        return redirect()->route('appointments.index')
            ->with('success', 'Vitals recorded! Patient is ready for doctor.');
    }

    // Doctor views vitals before consultation
    public function show($appointmentId)
    {
        $appointment = Appointment::with(['patient', 'doctor'])->findOrFail($appointmentId);
        $vital = Vital::where('appointment_id', $appointmentId)->first();
        return view('vitals.show', compact('appointment', 'vital'));
    }

    // Record vitals by patient only (walk-in / inpatient)
public function createByPatient(Request $request)
{
    $patient = Patient::findOrFail($request->patient_id);
    $existingVital = Vital::where('patient_id', $patient->id)
        ->whereDate('created_at', today())
        ->whereNull('appointment_id')
        ->first();
    return view('vitals.create-by-patient', compact('patient', 'existingVital'));
}

public function storeByPatient(Request $request)
{
    $request->validate([
        'patient_id'               => 'required|exists:patients,id',
        'blood_pressure_systolic'  => 'nullable|numeric',
        'blood_pressure_diastolic' => 'nullable|numeric',
        'temperature'              => 'nullable|numeric',
        'heart_rate'               => 'nullable|integer',
        'weight'                   => 'nullable|numeric',
        'height'                   => 'nullable|numeric',
        'oxygen_saturation'        => 'nullable|integer',
        'notes'                    => 'nullable|string',
    ]);

    $bmi = Vital::calculateBMI($request->weight, $request->height);

    Vital::updateOrCreate(
        [
            'patient_id'     => $request->patient_id,
            'appointment_id' => null,
            'created_at'     => today(),
        ],
        array_merge($request->all(), [
            'recorded_by' => auth()->id(),
            'bmi'         => $bmi,
            'status'      => 'Ready for Doctor',
        ])
    );

    return redirect()->route('nurse.dashboard')
        ->with('success', 'Vitals recorded successfully!');
}
}