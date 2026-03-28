<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Details - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">🏥 Hospital Management System</h1>
    <a href="{{ route('appointments.index') }}" class="text-sm hover:underline">← Back to Appointments</a>
</nav>

<div class="p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">Appointment Details</h2>
        <a href="{{ route('appointments.edit', $appointment) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">Edit</a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Patient</p>
                <p class="font-semibold">{{ $appointment->patient->full_name }}</p>
                <p class="text-xs text-blue-600">{{ $appointment->patient->patient_id }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Doctor</p>
                <p class="font-semibold">{{ $appointment->doctor->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Date</p>
                <p class="font-semibold">{{ $appointment->appointment_date }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Time</p>
                <p class="font-semibold">{{ $appointment->appointment_time }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Purpose</p>
                <p class="font-semibold">{{ $appointment->purpose ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                @php
                    $colors = [
                        'Pending'   => 'bg-yellow-100 text-yellow-700',
                        'Confirmed' => 'bg-green-100 text-green-700',
                        'Cancelled' => 'bg-red-100 text-red-700',
                        'Completed' => 'bg-blue-100 text-blue-700',
                    ];
                @endphp
                <span class="px-2 py-1 rounded-full text-xs {{ $colors[$appointment->status] }}">
                    {{ $appointment->status }}
                </span>
            </div>
            <div class="col-span-2">
                <p class="text-sm text-gray-500">Notes</p>
                <p class="font-semibold">{{ $appointment->notes ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
</body>
</html>