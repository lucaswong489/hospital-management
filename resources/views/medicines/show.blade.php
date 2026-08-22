<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medicine Details - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-5xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-pills text-yellow-500"></i> {{ $medicine->name }}
        </h2>
        <div class="flex gap-2">
            @can('edit inventory')
            <a href="{{ route('medicines.edit', $medicine) }}"
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            @endcan
            <a href="{{ route('medicines.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Top Section: Info + Stock -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        <!-- Medicine Info (2/3 width) -->
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-500"></i> Medicine Information
            </h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Medicine Code</p>
                    <p class="font-bold text-blue-600 mt-1">{{ $medicine->medicine_code }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Category</p>
                    <p class="font-semibold mt-1">{{ $medicine->category }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Unit</p>
                    <p class="font-semibold mt-1">{{ $medicine->unit }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Price</p>
                    <p class="font-semibold mt-1">RM {{ number_format($medicine->price, 2) }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Expiry Date</p>
                    <p class="font-semibold mt-1 {{ $medicine->isExpiringSoon() ? 'text-orange-600' : '' }}">
                        {{ $medicine->expiry_date ?? '-' }}
                        @if($medicine->isExpiringSoon())
                            <span class="text-xs bg-orange-100 text-orange-600 px-1.5 py-0.5 rounded ml-1">Expiring Soon</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Supplier</p>
                    <p class="font-semibold mt-1">{{ $medicine->supplier->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Status</p>
                    <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs
                        {{ $medicine->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $medicine->status }}
                    </span>
                </div>
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Reorder Level</p>
                    <p class="font-semibold mt-1">{{ $medicine->reorder_level }} {{ $medicine->unit }}(s)</p>
                </div>
                @if($medicine->description)
                <div class="col-span-2">
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Description</p>
                    <p class="font-semibold mt-1">{{ $medicine->description }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Stock Card (1/3 width) -->
        <div class="bg-white rounded-xl shadow-sm p-6 flex flex-col">
            <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                <i class="fas fa-boxes text-blue-500"></i> Current Stock
            </h3>

            <div class="text-center py-4">
                <p class="text-6xl font-bold {{ $medicine->isLowStock() ? 'text-red-600' : 'text-green-600' }}">
                    {{ $medicine->stock_quantity }}
                </p>
                <p class="text-gray-400 text-sm mt-1">{{ $medicine->unit }}(s)</p>
                @if($medicine->isLowStock())
                    <div class="mt-2 bg-red-50 text-red-600 text-xs px-3 py-1.5 rounded-lg inline-block">
                        ⚠️ Below reorder level ({{ $medicine->reorder_level }})
                    </div>
                @else
                    <div class="mt-2 bg-green-50 text-green-600 text-xs px-3 py-1.5 rounded-lg inline-block">
                        ✅ Stock sufficient
                    </div>
                @endif
            </div>

            @can('edit inventory')
            <div class="border-t pt-4 mt-auto space-y-4">

                <!-- Stock In -->
                <div>
                    <p class="text-xs font-semibold text-gray-600 mb-2 flex items-center gap-1">
                        <i class="fas fa-arrow-down text-green-500"></i> Stock In
                    </p>
                    <form method="POST" action="{{ route('medicines.stock-in', $medicine) }}" class="space-y-2">
                        @csrf
                        <input type="number" name="quantity" min="1" placeholder="Quantity"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400" required>
                        <input type="text" name="reason" placeholder="Reason (optional)"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                        <button class="w-full bg-green-500 text-white py-2 rounded-lg text-sm hover:bg-green-600 flex items-center justify-center gap-2">
                            <i class="fas fa-plus"></i> Add Stock
                        </button>
                    </form>
                </div>

                <!-- Stock Out -->
                <div>
                    <p class="text-xs font-semibold text-gray-600 mb-2 flex items-center gap-1">
                        <i class="fas fa-arrow-up text-red-500"></i> Stock Out
                    </p>
                    <form method="POST" action="{{ route('medicines.stock-out', $medicine) }}" class="space-y-2">
                        @csrf
                        <input type="number" name="quantity" min="1" placeholder="Quantity"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400" required>
                        <input type="text" name="reason" placeholder="Reason (optional)"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                        <button class="w-full bg-red-500 text-white py-2 rounded-lg text-sm hover:bg-red-600 flex items-center justify-center gap-2">
                            <i class="fas fa-minus"></i> Remove Stock
                        </button>
                    </form>
                </div>

            </div>
            @endcan
        </div>
    </div>

    <!-- Recent Transactions (Full Width) -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <i class="fas fa-history text-blue-500"></i> Recent Transactions
        </h3>

        @if($transactions->count())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Date & Time</th>
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Type</th>
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Quantity</th>
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Reason</th>
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">By</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($transactions as $tx)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-600">
                            {{ $tx->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $tx->type == 'Stock In' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $tx->type }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-bold
                            {{ $tx->type == 'Stock In' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $tx->type == 'Stock In' ? '+' : '-' }}{{ $tx->quantity }}
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $tx->reason ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $tx->user->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-10 text-gray-400">
            <i class="fas fa-inbox text-3xl mb-2 block"></i>
            No transactions yet.
        </div>
        @endif
    </div>

</div>
</body>
</html>