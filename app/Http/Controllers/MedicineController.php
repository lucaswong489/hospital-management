<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\InventoryTransaction;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->input('search');
        $category = $request->input('category');
        $filter   = $request->input('filter');

        $medicines = Medicine::with('supplier')
            ->when($search, fn($q) => $q->where('name', 'like', "%$search%")
                ->orWhere('medicine_code', 'like', "%$search%"))
            ->when($category, fn($q) => $q->where('category', $category))
            ->when($filter == 'low_stock', fn($q) => $q->whereColumn('stock_quantity', '<=', 'reorder_level'))
            ->when($filter == 'expiring', fn($q) => $q->whereDate('expiry_date', '<=', now()->addDays(30)))
            ->latest()->paginate(10);

        $categories = Medicine::distinct()->pluck('category');
        $lowStockCount = Medicine::whereColumn('stock_quantity', '<=', 'reorder_level')->count();
        $expiringCount = Medicine::whereDate('expiry_date', '<=', now()->addDays(30))->count();

        return view('medicines.index', compact(
            'medicines', 'search', 'category', 'filter',
            'categories', 'lowStockCount', 'expiringCount'
        ));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('medicines.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string',
            'category'      => 'required|string',
            'unit'          => 'required|string',
            'price'         => 'required|numeric|min:0',
            'stock_quantity'=> 'required|integer|min:0',
            'reorder_level' => 'required|integer|min:0',
            'expiry_date'   => 'nullable|date',
            'supplier_id'   => 'nullable|exists:suppliers,id',
        ]);

        // Auto generate medicine code
        $count = Medicine::withTrashed()->count() + 1;
        $code  = 'MED' . str_pad($count, 4, '0', STR_PAD_LEFT);

        Medicine::create(array_merge($request->all(), ['medicine_code' => $code]));

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine added successfully!');
    }

    public function show(Medicine $medicine)
    {
        $transactions = InventoryTransaction::with('user')
            ->where('medicine_id', $medicine->id)
            ->latest()->take(10)->get();
        return view('medicines.show', compact('medicine', 'transactions'));
    }

    public function edit(Medicine $medicine)
    {
        $suppliers = Supplier::all();
        return view('medicines.edit', compact('medicine', 'suppliers'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'name'          => 'required|string',
            'category'      => 'required|string',
            'unit'          => 'required|string',
            'price'         => 'required|numeric|min:0',
            'reorder_level' => 'required|integer|min:0',
            'expiry_date'   => 'nullable|date',
        ]);

        $wasLowStock = $medicine->isLowStock();

        $medicine->update($request->all());

        $this->notifyIfNewlyLowStock($medicine->fresh(), $wasLowStock);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine updated successfully!');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')
            ->with('success', 'Medicine deleted successfully!');
    }

    // Stock In / Stock Out
    public function stockIn(Request $request, Medicine $medicine)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'reason'   => 'nullable|string',
        ]);

        $medicine->increment('stock_quantity', $request->quantity);

        InventoryTransaction::create([
            'medicine_id' => $medicine->id,
            'user_id'     => auth()->id(),
            'type'        => 'Stock In',
            'quantity'    => $request->quantity,
            'reason'      => $request->reason,
        ]);

        return back()->with('success', 'Stock updated successfully!');
    }

    public function stockOut(Request $request, Medicine $medicine)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'reason'   => 'nullable|string',
        ]);

        if ($request->quantity > $medicine->stock_quantity) {
            return back()->withErrors(['quantity' => 'Insufficient stock!']);
        }

        $wasLowStock = $medicine->isLowStock();

        $medicine->decrement('stock_quantity', $request->quantity);

        InventoryTransaction::create([
            'medicine_id' => $medicine->id,
            'user_id'     => auth()->id(),
            'type'        => 'Stock Out',
            'quantity'    => $request->quantity,
            'reason'      => $request->reason,
        ]);

        $this->notifyIfNewlyLowStock($medicine->fresh(), $wasLowStock);

        return back()->with('success', 'Stock updated successfully!');
    }

    // Only fires the moment stock crosses into low-stock, not on every
    // subsequent stock-out/edit while it stays low — avoids notification spam.
    private function notifyIfNewlyLowStock(Medicine $medicine, bool $wasLowStock): void
    {
        if ($wasLowStock || ! $medicine->isLowStock()) {
            return;
        }

        Notification::notifyUsers(
            User::permission('view inventory')->get(),
            'Low Stock Alert',
            "{$medicine->name} ({$medicine->medicine_code}) has reached low stock: {$medicine->stock_quantity} {$medicine->unit}(s) left (reorder level: {$medicine->reorder_level}).",
            'Inventory'
        );
    }

    public function search(Request $request)
{
    $query = $request->input('q');
    $medicines = Medicine::where('status', 'Active')
        ->where('stock_quantity', '>', 0)
        ->where(function($q) use ($query) {
            $q->where('name', 'like', "%$query%")
              ->orWhere('medicine_code', 'like', "%$query%")
              ->orWhere('category', 'like', "%$query%");
        })
        ->select('id', 'name', 'medicine_code', 'category', 'unit', 'price', 'stock_quantity')
        ->limit(10)
        ->get();

    return response()->json($medicines);
}
}