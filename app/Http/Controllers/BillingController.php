<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Payment;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');

        $bills = Bill::with(['patient', 'createdBy'])
            ->when($search, function ($q) use ($search) {
                $q->where('bill_number', 'like', "%$search%")
                  ->orWhereHas('patient', fn($p) => $p->where('full_name', 'like', "%$search%")
                      ->orWhere('patient_id', 'like', "%$search%"));
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()->paginate(10);

        $stats = [
            'total'   => Bill::count(),
            'unpaid'  => Bill::where('status', 'Unpaid')->count(),
            'paid'    => Bill::where('status', 'Paid')->count(),
            'revenue' => Bill::where('status', 'Paid')->sum('grand_total'),
        ];

        return view('billing.index', compact('bills', 'stats', 'search', 'status'));
    }

    public function create(Request $request)
    {
        $patients     = Patient::where('status', 'Active')->get();
        $selectedPatient = $request->patient_id ? Patient::with([
            'appointments' => fn($q) => $q->where('status', 'Completed')->latest(),
            'medicalRecords.prescriptions.items.medicine',
        ])->find($request->patient_id) : null;

        return view('billing.create', compact('patients', 'selectedPatient'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'items'            => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.type'        => 'required|string',
            'items.*.quantity'    => 'required|numeric|min:1',
            'items.*.unit_price'  => 'required|numeric|min:0',
        ]);

        // Calculate totals
        $totalAmount = 0;
        foreach ($request->items as $item) {
            $totalAmount += $item['quantity'] * $item['unit_price'];
        }

        $discount   = $request->discount ?? 0;
        $tax        = $request->tax ?? 0;
        $grandTotal = $totalAmount - $discount + $tax;

        $bill = Bill::create([
            'bill_number'    => Bill::generateBillNumber(),
            'patient_id'     => $request->patient_id,
            'user_id'        => auth()->id(),
            'appointment_id' => $request->appointment_id ?: null,
            'total_amount'   => $totalAmount,
            'discount'       => $discount,
            'tax'            => $tax,
            'grand_total'    => $grandTotal,
            'status'         => 'Unpaid',
            'notes'          => $request->notes,
        ]);

        foreach ($request->items as $item) {
            BillItem::create([
                'bill_id'     => $bill->id,
                'description' => $item['description'],
                'type'        => $item['type'],
                'quantity'    => $item['quantity'],
                'unit_price'  => $item['unit_price'],
                'subtotal'    => $item['quantity'] * $item['unit_price'],
            ]);
        }

        Notification::notifyUsers(
            User::permission('create bills')->get(),
            'Outstanding Payment',
            "Bill {$bill->bill_number} for {$bill->patient->full_name} is outstanding: RM " . number_format($bill->grand_total, 2) . '.',
            'Billing'
        );

        return redirect()->route('billing.show', $bill)
            ->with('success', 'Bill generated successfully!');
    }

    public function show(Bill $billing)
    {
        $billing->load(['patient', 'createdBy', 'items', 'payments', 'appointment']);
        return view('billing.show', compact('billing'));
    }

    public function processPayment(Request $request, Bill $billing)
    {
        $request->validate([
            'amount_paid'      => 'required|numeric|min:0',
            'payment_method'   => 'required|in:Cash,Card,Online',
            'reference_number' => 'nullable|string',
        ]);

        Payment::create([
            'bill_id'          => $billing->id,
            'amount_paid'      => $request->amount_paid,
            'payment_method'   => $request->payment_method,
            'paid_at'          => now(),
            'reference_number' => $request->reference_number,
        ]);

        // Check if fully paid
        $totalPaid = $billing->payments()->sum('amount_paid');
        if ($totalPaid >= $billing->grand_total) {
            $billing->update([
                'status'         => 'Paid',
                'payment_method' => $request->payment_method,
            ]);
        }

        return back()->with('success', 'Payment recorded successfully!');
    }

    public function cancel(Bill $billing)
    {
        $billing->update(['status' => 'Cancelled']);
        return back()->with('success', 'Bill cancelled.');
    }

    public function receipt(Bill $billing)
    {
        $billing->load(['patient', 'createdBy', 'items', 'payments']);
        return view('billing.receipt', compact('billing'));
    }

    public function downloadReceipt(Bill $billing)
    {
        $billing->load(['patient', 'createdBy', 'items', 'payments']);

        $pdf = Pdf::loadView('billing.receipt-pdf', compact('billing'))->setPaper('a5', 'portrait');

        return $pdf->download($billing->bill_number . '_receipt.pdf');
    }

    // Get patient appointments & prescriptions for billing
    public function getPatientData(Request $request)
    {
        $patient = Patient::with([
            'appointments' => fn($q) => $q->where('status', 'Completed')
                ->whereDoesntHave('bill')->latest()->take(5),
            'medicalRecords' => fn($q) => $q->with([
                'prescriptions' => fn($p) => $p->where('status', 'Completed')
                    ->with('items.medicine'),
            ])->latest()->take(3),
        ])->find($request->patient_id);

        return response()->json($patient);
    }

    public function getPatientPrescriptions(Request $request)
{
    $patient = Patient::findOrFail($request->patient_id);

    // Get all completed prescriptions with medicine details
    $medicines = [];

    $prescriptions = \App\Models\Prescription::whereHas('medicalRecord', function($q) use ($patient) {
            $q->where('patient_id', $patient->id);
        })
        ->where('status', 'Completed')
        ->with('items.medicine')
        ->get();

    foreach ($prescriptions as $prescription) {
        foreach ($prescription->items as $item) {
            if ($item->medicine) {
                $medicines[] = [
                    'prescription_id' => $prescription->id,
                    'name'            => $item->medicine->name,
                    'medicine_code'   => $item->medicine->medicine_code,
                    'quantity'        => $item->quantity,
                    'unit'            => $item->medicine->unit,
                    'price'           => $item->medicine->price,
                    'subtotal'        => $item->quantity * $item->medicine->price,
                ];
            }
        }
    }

    return response()->json([
        'patient'  => $patient->only(['id', 'full_name', 'patient_id']),
        'medicines' => $medicines,
        'total'    => count($medicines),
    ]);
}
}