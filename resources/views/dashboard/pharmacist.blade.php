<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pharmacist Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<nav class="bg-yellow-600 text-white px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">🏥 Hospital Management System</h1>
    <div class="flex items-center gap-4">
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-red-500 px-3 py-1 rounded text-sm">Logout</button>
        </form>
    </div>
</nav>
<div class="p-6">
    <h2 class="text-2xl font-bold text-gray-700 mb-6">Pharmacist Dashboard</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <p class="text-gray-500 text-sm">Total Medicines</p>
            <p class="text-3xl font-bold text-yellow-600">{{ $data['total_medicines'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
            <p class="text-gray-500 text-sm">Low Stock</p>
            <p class="text-3xl font-bold text-red-600">{{ $data['low_stock'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
            <p class="text-gray-500 text-sm">Expiring Soon (30 days)</p>
            <p class="text-3xl font-bold text-orange-600">{{ $data['expiring_soon'] }}</p>
        </div>
    </div>
</div>
</body>
</html>