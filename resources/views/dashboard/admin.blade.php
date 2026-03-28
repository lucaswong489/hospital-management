<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="min-h-screen">
    <!-- Navbar -->
    <nav class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center">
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
        <h2 class="text-2xl font-bold text-gray-700 mb-6">Admin Dashboard</h2>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <p class="text-gray-500 text-sm">Total Patients</p>
                <p class="text-3xl font-bold text-blue-600">{{ $data['total_patients'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <p class="text-gray-500 text-sm">Total Appointments</p>
                <p class="text-3xl font-bold text-green-600">{{ $data['total_appointments'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <p class="text-gray-500 text-sm">Total Employees</p>
                <p class="text-3xl font-bold text-purple-600">{{ $data['total_employees'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
                <p class="text-gray-500 text-sm">Total Medicines</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $data['total_medicines'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <p class="text-gray-500 text-sm">Low Stock Alert</p>
                <p class="text-3xl font-bold text-red-600">{{ $data['low_stock'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-indigo-500">
                <p class="text-gray-500 text-sm">Total Bills</p>
                <p class="text-3xl font-bold text-indigo-600">{{ $data['total_bills'] }}</p>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Quick Access</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('patients.index') }}" class="bg-blue-100 text-blue-700 p-4 rounded-lg text-center hover:bg-blue-200">
                    👥 Patients
                </a>
                <a href="#" class="bg-green-100 text-green-700 p-4 rounded-lg text-center hover:bg-green-200">
                    📅 Appointments
                </a>
                <a href="#" class="bg-purple-100 text-purple-700 p-4 rounded-lg text-center hover:bg-purple-200">
                    💊 Inventory
                </a>
                <a href="#" class="bg-yellow-100 text-yellow-700 p-4 rounded-lg text-center hover:bg-yellow-200">
                    👨‍💼 Employees
                </a>
                <a href="#" class="bg-red-100 text-red-700 p-4 rounded-lg text-center hover:bg-red-200">
                    💰 Billing
                </a>
                <a href="#" class="bg-indigo-100 text-indigo-700 p-4 rounded-lg text-center hover:bg-indigo-200">
                    📊 Reports
                </a>
                <a href="#" class="bg-pink-100 text-pink-700 p-4 rounded-lg text-center hover:bg-pink-200">
                    🏥 EMR
                </a>
                <a href="#" class="bg-gray-100 text-gray-700 p-4 rounded-lg text-center hover:bg-gray-200">
                    ⚙️ Users
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>