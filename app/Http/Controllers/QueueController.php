<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    // Main queue display (Today's queue)
    public function index(Request $request)
    {
        $type   = $request->input('type');
        $status = $request->input('status');
        $doctorId = $request->input('doctor_id');

        $queues = Queue::with(['patient', 'doctor', 'appointment'])
            ->where('queue_date', today())
            ->when($type, fn($q) => $q->where('type', $type))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($doctorId, fn($q) => $q->where('doctor_id', $doctorId))
            ->orderBy('priority', 'desc')
            ->orderBy('id', 'asc')
            ->get();

        $doctors = User::role('Doctor')->get();

        // Stats
        $stats = [
            'waiting'    => Queue::where('queue_date', today())->where('status', 'Waiting')->count(),
            'called'     => Queue::where('queue_date', today())->where('status', 'Called')->count(),
            'in_consult' => Queue::where('queue_date', today())->where('status', 'In Consultation')->count(),
            'completed'  => Queue::where('queue_date', today())->where('status', 'Completed')->count(),
            'total'      => Queue::where('queue_date', today())->count(),
        ];

        // Current serving
        $currentServing = Queue::with('patient')
            ->where('queue_date', today())
            ->whereIn('status', ['Called', 'In Consultation'])
            ->orderBy('priority', 'desc')
            ->orderBy('id', 'asc')
            ->get();

        return view('queues.index', compact(
            'queues', 'stats', 'currentServing',
            'doctors', 'type', 'status', 'doctorId'
        ));
    }

    // Check-in patient (Receptionist)
    public function checkin(Request $request)
    {
        $request->validate([
            'patient_id'     => 'required|exists:patients,id',
            'type'           => 'required|in:General,Specialist,Emergency',
            'doctor_id'      => 'nullable|exists:users,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'priority'       => 'nullable|integer|min:0|max:2',
        ]);

        // Check if patient already in queue today
        $existing = Queue::where('patient_id', $request->patient_id)
            ->where('queue_date', today())
            ->whereNotIn('status', ['Completed', 'Skipped'])
            ->first();

        if ($existing) {
            return back()->with('error', 'Patient is already in queue! Queue: ' . $existing->queue_number);
        }

        $queueNumber = Queue::generateNumber($request->type);

        $priority = $request->type === 'Emergency' ? 2 : ($request->priority ?? 0);

        Queue::create([
            'patient_id'     => $request->patient_id,
            'appointment_id' => $request->appointment_id,
            'doctor_id'      => $request->doctor_id,
            'queue_number'   => $queueNumber,
            'type'           => $request->type,
            'status'         => 'Waiting',
            'priority'       => $priority,
            'queue_date'     => today(),
            'check_in_time'  => now()->format('H:i:s'),
            'notes'          => $request->notes,
        ]);

        // Update appointment status if linked
        if ($request->appointment_id) {
            Appointment::find($request->appointment_id)
                ->update(['status' => 'Confirmed']);
        }

        return redirect()->route('queues.index')
            ->with('success', "Patient checked in! Queue number: $queueNumber");
    }

    // Call next patient (Nurse/Receptionist)
    public function callNext(Request $request)
    {
        $query = Queue::where('queue_date', today())
            ->where('status', 'Waiting')
            ->orderBy('priority', 'desc')
            ->orderBy('id', 'asc');

        if ($request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $next = $query->first();

        if (!$next) {
            return back()->with('error', 'No patients waiting in queue!');
        }

        $next->update([
            'status'      => 'Called',
            'called_time' => now()->format('H:i:s'),
        ]);

        return back()->with('success', "Called: {$next->queue_number} — {$next->patient->full_name}");
    }

    // Call specific patient
    public function call(Queue $queue)
    {
        $queue->update([
            'status'      => 'Called',
            'called_time' => now()->format('H:i:s'),
        ]);

        return back()->with('success', "Called: {$queue->queue_number} — {$queue->patient->full_name}");
    }

    // Mark as In Consultation
    public function startConsult(Queue $queue)
    {
        $queue->update(['status' => 'In Consultation']);
        return back()->with('success', 'Consultation started!');
    }

    // Mark as Completed
    public function complete(Queue $queue)
    {
        $queue->update([
            'status'         => 'Completed',
            'completed_time' => now()->format('H:i:s'),
        ]);

        return back()->with('success', "Queue {$queue->queue_number} completed!");
    }

    // Skip patient
    public function skip(Queue $queue)
    {
        $queue->update(['status' => 'Skipped']);
        return back()->with('success', "Queue {$queue->queue_number} skipped.");
    }

    // Display board (public view - no auth)
    public function display()
    {
        $currentServing = Queue::with('patient')
            ->where('queue_date', today())
            ->whereIn('status', ['Called', 'In Consultation'])
            ->orderBy('priority', 'desc')
            ->orderBy('id')
            ->get();

        $waiting = Queue::with('patient')
            ->where('queue_date', today())
            ->where('status', 'Waiting')
            ->orderBy('priority', 'desc')
            ->orderBy('id')
            ->take(10)
            ->get();

        $completed = Queue::where('queue_date', today())
            ->where('status', 'Completed')
            ->count();

        return view('queues.display', compact('currentServing', 'waiting', 'completed'));
    }
}