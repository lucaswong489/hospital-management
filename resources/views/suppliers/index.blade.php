<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suppliers - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700"><i class="fas fa-truck text-blue-600"></i> Suppliers</h2>
        @can('create inventory')
        <a href="{{ route('suppliers.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Add Supplier
        </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Search -->
    <form method="GET" action="{{ route('suppliers.index') }}" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search name, contact person, phone or email..."
               class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
        <a href="{{ route('suppliers.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Clear</a>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Contact Person</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Medicines</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($suppliers as $supplier)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-semibold">{{ $supplier->name }}</td>
                    <td class="px-4 py-3">{{ $supplier->contact_person ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $supplier->phone }}</td>
                    <td class="px-4 py-3">{{ $supplier->email ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                            {{ $supplier->medicines_count }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1 flex-wrap">
                            <a href="{{ route('suppliers.show', $supplier) }}"
                               class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs hover:bg-blue-200">View</a>
                            @can('edit inventory')
                            <a href="{{ route('suppliers.edit', $supplier) }}"
                               class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs hover:bg-yellow-200">Edit</a>
                            @endcan
                            @can('delete inventory')
                            <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}"
                                  onsubmit="return confirm('Delete this supplier?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs hover:bg-red-200">Delete</button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">No suppliers found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $suppliers->links() }}</div>
</div>
</body>
</html>
