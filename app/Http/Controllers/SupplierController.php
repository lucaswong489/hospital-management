<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $suppliers = Supplier::withCount('medicines')
            ->when($search, fn($q) => $q->where('name', 'like', "%$search%")
                ->orWhere('contact_person', 'like', "%$search%")
                ->orWhere('phone', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%"))
            ->latest()->paginate(10);

        return view('suppliers.index', compact('suppliers', 'search'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'required|string|max:50',
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string',
        ]);

        Supplier::create($request->only(['name', 'contact_person', 'phone', 'email', 'address']));

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier added successfully!');
    }

    public function show(Supplier $supplier)
    {
        $medicines = $supplier->medicines()->latest()->paginate(10);
        return view('suppliers.show', compact('supplier', 'medicines'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'required|string|max:50',
            'email'          => 'nullable|email|max:255',
            'address'        => 'nullable|string',
        ]);

        $supplier->update($request->only(['name', 'contact_person', 'phone', 'email', 'address']));

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully!');
    }

    public function destroy(Supplier $supplier)
    {
        // Safe delete: the medicines.supplier_id FK is nullOnDelete (DB-safe either way),
        // but we still block deletion at the app level to avoid silently orphaning stock records.
        $medicineCount = $supplier->medicines()->count();

        if ($medicineCount > 0) {
            return back()->with('error',
                "Cannot delete '{$supplier->name}': {$medicineCount} medicine(s) are still linked to this supplier. Reassign or remove those medicines first.");
        }

        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully!');
    }
}
