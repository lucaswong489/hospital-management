<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Billing - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-700">
                <i class="fas fa-file-invoice-dollar text-blue-600"></i> Billing
            </h2>
            <p class="text-sm text-gray-400 mt-1">Manage patient bills and payments</p>
        </div>
        @can('create bills')
        <a href="{{ route('billing.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
            <i class="fas fa-plus"></i> Generate Bill
        </a>
        @endcan
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
            <p class="text-xs text-gray-400">Total Bills</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-yellow-500">
            <p class="text-xs text-gray-400">Unpaid</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['unpaid'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <p class="text-xs text-gray-400">Paid</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['paid'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-purple-500">
            <p class="text-xs text-gray-400">Total Revenue</p>
            <p class="text-xl font-bold text-purple-600">RM {{ number_format($stats['revenue'], 2) }}</p>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('billing.index') }}" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search bill number or patient..."
               class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <select name="status" class="border rounded-lg px-3 py-2">
            <option value="">All Status</option>
            @foreach(['Unpaid','Paid','Cancelled'] as $s)
                <option value="{{ $s }}" {{ $status == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
        <a href="{{ route('billing.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Clear</a>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">Bill No.</th>
                    <th class="px-4 py-3">Patient</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Items</th>
                    <th class="px-4 py-3">Total (RM)</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($bills as $bill)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono font-bold text-blue-600">
                        {{ $bill->bill_number }}
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $bill->patient->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $bill->patient->patient_id }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">
                        {{ $bill->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ $bill->items->count() }} item(s)
                    </td>
                    <td class="px-4 py-3 font-bold">
                        {{ number_format($bill->grand_total, 2) }}
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $statusColors = [
                                'Unpaid'    => 'bg-yellow-100 text-yellow-700',
                                'Paid'      => 'bg-green-100 text-green-700',
                                'Cancelled' => 'bg-red-100 text-red-700',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs {{ $statusColors[$bill->status] }}">
                            {{ $bill->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1 flex-wrap">
                            <a href="{{ route('billing.show', $bill) }}"
                               class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs hover:bg-blue-200">
                                View
                            </a>
                            <a href="{{ route('billing.receipt', $bill) }}" target="_blank"
                               class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs hover:bg-green-200">
                                <i class="fas fa-print"></i> Receipt
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                        <i class="fas fa-file-invoice text-3xl mb-2 block"></i>
                        No bills found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $bills->links() }}</div>
</div>
</body>
</html>