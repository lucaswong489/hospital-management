<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index()
    {
        $prescriptions = Prescription::with(['medicalRecord.patient', 'doctor'])
            ->latest()->paginate(10);
        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create(Request $request)
    {
        $medicalRecord = MedicalRecord::with('patient')->findOrFail($request->medical_record_id);
        $medicines = Medicine::where('status', 'Active')->where('stock_quantity', '>', 0)->get();
        return view('prescriptions.create', compact('medicalRecord', 'medicines'));
    }

public function store(Request $request)
{
    $request->validate([
        'medical_record_id'           => 'required|exists:medical_records,id',
        'prescribed_date'             => 'required|date',
        'notes'                       => 'nullable|string',
        'medicines'                   => 'required|array|min:1',
        'medicines.*.medicine_id'     => 'required|exists:medicines,id',
        'medicines.*.quantity'        => 'required|integer|min:1',
        'medicines.*.dosage'          => 'required|string',
        'medicines.*.frequency'       => 'required|string',
        'medicines.*.duration'        => 'required|string',
    ]);

    $prescription = Prescription::create([
        'medical_record_id' => $request->medical_record_id,
        'user_id'           => auth()->id(),
        'prescribed_date'   => $request->prescribed_date,
        'notes'             => $request->notes,
        'status'            => 'Active',
    ]);

    foreach ($request->medicines as $item) {
        PrescriptionItem::create([
            'prescription_id' => $prescription->id,
            'medicine_id'     => $item['medicine_id'],
            'quantity'        => $item['quantity'],
            'dosage'          => $item['dosage'],
            'frequency'       => $item['frequency'],
            'duration'        => $item['duration'],
            'instructions'    => $item['instructions'] ?? null,
        ]);
    }

    return redirect()->route('medical-records.show', $request->medical_record_id)
        ->with('success', 'Prescription saved successfully!');
}

    public function show(Prescription $prescription)
    {
        $prescription->load(['medicalRecord.patient', 'doctor', 'items.medicine']);
        return view('prescriptions.show', compact('prescription'));
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return back()->with('success', 'Prescription deleted successfully!');
    }

    public function dispense(Prescription $prescription)
{
    // Check if already dispensed
    if ($prescription->status === 'Completed') {
        return back()->with('error', 'This prescription has already been dispensed!');
    }

    // Check stock for all items first
    foreach ($prescription->items as $item) {
        $medicine = $item->medicine;
        if ($medicine->stock_quantity < $item->quantity) {
            return back()->with('error', "Insufficient stock for {$medicine->name}! Available: {$medicine->stock_quantity}");
        }
    }

    // Stock Out each medicine
    foreach ($prescription->items as $item) {
        $medicine = $item->medicine;

        // Deduct stock
        $medicine->decrement('stock_quantity', $item->quantity ?? 1);

        // Record transaction
        \App\Models\InventoryTransaction::create([
            'medicine_id' => $medicine->id,
            'user_id'     => auth()->id(),
            'type'        => 'Stock Out',
            'quantity'    => $item->quantity ?? 1,
            'reason'      => 'Dispensed - Prescription #' . $prescription->id,
        ]);
    }

    // Update prescription status
    $prescription->update(['status' => 'Completed']);

    return back()->with('success', 'Medicines dispensed successfully! Stock updated.');
}
}