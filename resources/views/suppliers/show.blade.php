<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supplier Details - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-5xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-truck text-blue-600"></i> {{ $supplier->name }}
        </h2>
        <div class="flex gap-2">
            @can('edit inventory')
            <a href="{{ route('suppliers.edit', $supplier) }}"
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            @endcan
            <a href="{{ route('suppliers.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Supplier Info -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <i class="fas fa-info-circle text-blue-500"></i> Supplier Information
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Contact Person</p>
                <p class="font-semibold mt-1">{{ $supplier->contact_person ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Phone</p>
                <p class="font-semibold mt-1">{{ $supplier->phone }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Email</p>
                <p class="font-semibold mt-1">{{ $supplier->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Medicines Supplied</p>
                <p class="font-semibold mt-1">{{ $medicines->total() }}</p>
            </div>
            @if($supplier->address)
            <div class="col-span-2 md:col-span-4">
                <p class="text-xs text-gray-400 uppercase tracking-wide">Address</p>
                <p class="font-semibold mt-1">{{ $supplier->address }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Medicines from this Supplier -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <i class="fas fa-pills text-yellow-500"></i> Medicines from this Supplier
        </h3>

        @if($medicines->count())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Code</th>
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Name</th>
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Category</th>
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Stock</th>
                        <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($medicines as $medicine)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-blue-600">{{ $medicine->medicine_code }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('medicines.show', $medicine) }}" class="font-semibold hover:underline">
                                {{ $medicine->name }}
                            </a>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $medicine->category }}</td>
                        <td class="px-4 py-3 {{ $medicine->isLowStock() ? 'text-red-600 font-bold' : 'text-gray-700' }}">
                            {{ $medicine->stock_quantity }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs
                                {{ $medicine->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $medicine->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $medicines->links() }}</div>
        @else
        <div class="text-center py-10 text-gray-400">
            <i class="fas fa-inbox text-3xl mb-2 block"></i>
            No medicines linked to this supplier yet.
        </div>
        @endif
    </div>

</div>
</body>
</html>
