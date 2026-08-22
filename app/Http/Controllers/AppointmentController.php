<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $appointments = Appointment::with(['patient', 'doctor'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('patient', function ($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")
                      ->orWhere('patient_id', 'like', "%$search%");
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('appointments.index', compact('appointments', 'search', 'status'));
    }

    public function create()
    {
        $patients = Patient::where('status', 'Active')->get();
        $doctors  = User::role('Doctor')->get();
        return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'user_id'          => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'purpose'          => 'nullable|string',
            'notes'            => 'nullable|string',
        ]);

        // Check double booking
        $exists = Appointment::where('user_id', $request->user_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereNotIn('status', ['Cancelled'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['appointment_time' => 'This doctor already has an appointment at this time.'])->withInput();
        }

        $appointment = Appointment::create($request->all());

        Notification::create([
            'user_id' => $appointment->user_id,
            'title'   => 'New Appointment',
            'message' => "Appointment with {$appointment->patient->full_name} scheduled on "
                . \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')
                . ' at ' . \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') . '.',
            'type'    => 'Appointment',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment booked successfully!');
    }

    public function show(Appointment $appointment)
    {
        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::where('status', 'Active')->get();
        $doctors  = User::role('Doctor')->get();
        return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'user_id'          => 'required|exists:users,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status'           => 'required|in:Pending,Confirmed,Cancelled,Completed',
        ]);

        // Check double booking (exclude current)
        $exists = Appointment::where('user_id', $request->user_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->where('id', '!=', $appointment->id)
            ->whereNotIn('status', ['Cancelled'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['appointment_time' => 'This doctor already has an appointment at this time.'])->withInput();
        }

        $appointment->update($request->all());

        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully!');
    }
}