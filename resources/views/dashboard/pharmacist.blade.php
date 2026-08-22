@extends('layouts.app')
@section('title', 'Pharmacist Dashboard')
@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Welcome, {{ auth()->user()->name }} 💊
            </h2>
            <p class="text-gray-500 text-sm mt-1">
                {{ now()->format('l, d F Y') }}
            </p>
        </div>

        <a href="{{ route('medicines.create') }}"
           class="bg-yellow-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-700 flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Medicine
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Total Medicines</p>
                    <p class="text-3xl font-bold text-yellow-600">
                        {{ $data['total_medicines'] }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-pills text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Low Stock</p>
                    <p class="text-3xl font-bold text-red-600">
                        {{ $data['low_stock'] }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Expiring Soon</p>
                    <p class="text-3xl font-bold text-orange-600">
                        {{ $data['expiring_soon'] }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-times text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Low Stock -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
                Low Stock Medicines
            </h3>
            <a href="{{ route('medicines.index', ['filter' => 'low_stock']) }}"
               class="text-blue-600 text-sm hover:underline">
                View All →
            </a>
        </div>

        @php
            $lowStock = \App\Models\Medicine::whereColumn('stock_quantity', '<=', 'reorder_level')
                ->take(5)->get();
        @endphp

        @forelse($lowStock as $med)
        <div class="flex items-center justify-between p-3 border-b last:border-0 hover:bg-gray-50">
            <div>
                <p class="font-semibold text-sm">{{ $med->name }}</p>
                <p class="text-xs text-gray-400">
                    {{ $med->medicine_code }} · {{ $med->category }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-red-600 font-bold">{{ $med->stock_quantity }} left</p>
                    <p class="text-xs text-gray-400">Min: {{ $med->reorder_level }}</p>
                </div>

                <a href="{{ route('medicines.show', $med) }}"
                   class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-lg text-xs hover:bg-yellow-200">
                    Stock In
                </a>
            </div>
        </div>

        @empty
        <p class="text-center text-gray-400 py-8">
            All stocks are sufficient ✅
        </p>
        @endforelse
    </div>

    <!-- ✅ Pending Prescriptions（新增） -->
    <div class="bg-white rounded-xl shadow-sm p-6 mt-6">

        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-prescription text-purple-600"></i>
                Pending Prescriptions
            </h3>
            <a href="{{ route('prescriptions.index') }}"
               class="text-blue-600 text-sm hover:underline">
                View All →
            </a>
        </div>

        @php
            $pendingRx = \App\Models\Prescription::with(['medicalRecord.patient', 'items.medicine'])
                ->where('status', 'Active')
                ->latest()
                ->take(5)
                ->get();
        @endphp

        @forelse($pendingRx as $rx)
        <div class="flex items-center justify-between p-3 border-b last:border-0 hover:bg-gray-50 rounded-lg">

            <div>
                <p class="font-semibold text-sm">
                    {{ $rx->medicalRecord->patient->full_name }}
                </p>

                <p class="text-xs text-gray-400">
                    {{ $rx->medicalRecord->patient->patient_id }} ·
                    {{ $rx->items->count() }} medicine(s) ·
                    {{ $rx->prescribed_date }}
                </p>

                <div class="flex flex-wrap gap-1 mt-1">
                    @foreach($rx->items as $item)
                    <span class="bg-purple-50 text-purple-600 px-1.5 py-0.5 rounded text-xs">
                        {{ $item->medicine->name }} x{{ $item->quantity }}
                    </span>
                    @endforeach
                </div>
            </div>

            <div class="flex gap-2 ml-4">

                <a href="{{ route('prescriptions.show', $rx) }}"
                   class="bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg text-xs hover:bg-blue-200">
                    View
                </a>

                <form method="POST" action="{{ route('prescriptions.dispense', $rx) }}"
                      onsubmit="return confirm('Dispense medicines?')">
                    @csrf
                    <button class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs hover:bg-green-700 flex items-center gap-1">
                        <i class="fas fa-pills"></i> Dispense
                    </button>
                </form>

            </div>

        </div>

        @empty
        <p class="text-center text-gray-400 py-4 text-sm">
            No pending prescriptions ✅
        </p>
        @endforelse

    </div>

</div>

@endsection