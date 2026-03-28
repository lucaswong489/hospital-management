<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">🏥 Hospital Management System</h1>
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="text-sm hover:underline">Dashboard</a>
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-red-500 px-3 py-1 rounded text-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">📅 Appointments</h2>
        <a href="{{ route('appointments.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Book Appointment
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter -->
    <form method="GET" action="{{ route('appointments.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search patient name or ID..."
               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <select name="status" class="border rounded-lg px-3 py-2">
            <option value="">All Status</option>
            @foreach(['Pending','Confirmed','Cancelled','Completed'] as $s)
                <option value="{{ $s }}" {{ $status == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
        <a href="{{ route('appointments.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Clear</a>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Patient</th>
                    <th class="px-4 py-3">Doctor</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Time</th>
                    <th class="px-4 py-3">Purpose</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($appointments as $appointment)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $appointment->patient->full_name }}</p>
                        <p class="text-xs text-blue-600">{{ $appointment->patient->patient_id }}</p>
                    </td>
                    <td class="px-4 py-3">{{ $appointment->doctor->name }}</td>
                    <td class="px-4 py-3">{{ $appointment->appointment_date }}</td>
                    <td class="px-4 py-3">{{ $appointment->appointment_time }}</td>
                    <td class="px-4 py-3">{{ $appointment->purpose ?? '-' }}</td>
                    <td class="px-4 py-3">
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
                    </td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('appointments.show', $appointment) }}"
                           class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-200">View</a>
                        <a href="{{ route('appointments.edit', $appointment) }}"
                           class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs hover:bg-yellow-200">Edit</a>
                        <form method="POST" action="{{ route('appointments.destroy', $appointment) }}"
                              onsubmit="return confirm('Delete this appointment?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs hover:bg-red-200">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">No appointments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $appointments->links() }}</div>
</div>

</body>
</html>