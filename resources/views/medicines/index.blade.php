<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medicines - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">💊 Medicine Inventory</h2>
        @can('create inventory')
        <a href="{{ route('medicines.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Add Medicine
        </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Alert Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <a href="{{ route('medicines.index', ['filter' => 'low_stock']) }}"
           class="bg-red-50 border border-red-200 rounded-lg p-4 flex items-center gap-3 hover:bg-red-100">
            <span class="text-2xl">⚠️</span>
            <div>
                <p class="text-sm text-red-600">Low Stock Items</p>
                <p class="text-2xl font-bold text-red-700">{{ $lowStockCount }}</p>
            </div>
        </a>
        <a href="{{ route('medicines.index', ['filter' => 'expiring']) }}"
           class="bg-orange-50 border border-orange-200 rounded-lg p-4 flex items-center gap-3 hover:bg-orange-100">
            <span class="text-2xl">📅</span>
            <div>
                <p class="text-sm text-orange-600">Expiring Soon (30 days)</p>
                <p class="text-2xl font-bold text-orange-700">{{ $expiringCount }}</p>
            </div>
        </a>
    </div>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('medicines.index') }}" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search medicine name or code..."
               class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <select name="category" class="border rounded-lg px-3 py-2">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
        <a href="{{ route('medicines.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Clear</a>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Category</th>
                    <th class="px-4 py-3">Unit</th>
                    <th class="px-4 py-3">Price (RM)</th>
                    <th class="px-4 py-3">Stock</th>
                    <th class="px-4 py-3">Expiry</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($medicines as $medicine)
                <tr class="hover:bg-gray-50 {{ $medicine->isLowStock() ? 'bg-red-50' : '' }}">
                    <td class="px-4 py-3 font-mono text-blue-600">{{ $medicine->medicine_code }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $medicine->name }}</td>
                    <td class="px-4 py-3">{{ $medicine->category }}</td>
                    <td class="px-4 py-3">{{ $medicine->unit }}</td>
                    <td class="px-4 py-3">{{ number_format($medicine->price, 2) }}</td>
                    <td class="px-4 py-3">
                        <span class="{{ $medicine->isLowStock() ? 'text-red-600 font-bold' : 'text-gray-700' }}">
                            {{ $medicine->stock_quantity }}
                            @if($medicine->isLowStock())
                                <span class="text-xs bg-red-100 text-red-600 px-1 rounded">Low</span>
                            @endif
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($medicine->expiry_date)
                            <span class="{{ $medicine->isExpiringSoon() ? 'text-orange-600 font-bold' : '' }}">
                                {{ $medicine->expiry_date }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $medicine->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $medicine->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1 flex-wrap">
                            <a href="{{ route('medicines.show', $medicine) }}"
                               class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs hover:bg-blue-200">View</a>
                            @can('edit inventory')
                            <a href="{{ route('medicines.edit', $medicine) }}"
                               class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs hover:bg-yellow-200">Edit</a>
                            @endcan
                            @can('delete inventory')
                            <form method="POST" action="{{ route('medicines.destroy', $medicine) }}"
                                  onsubmit="return confirm('Delete this medicine?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs hover:bg-red-200">Delete</button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-8 text-center text-gray-400">No medicines found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $medicines->links() }}</div>
</div>
</body>
</html>