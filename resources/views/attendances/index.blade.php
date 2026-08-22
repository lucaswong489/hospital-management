<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')
<div class="p-6 max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-700">
                <i class="fas fa-clock text-teal-600"></i> Attendance Management
            </h2>
            <p class="text-sm text-gray-400 mt-1">{{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}</p>
        </div>
        <!-- Clock In/Out for current user -->
@if($myEmployee)
<div class="flex gap-2">
    @if(!$myAttendance)
    <button onclick="handleClockIn()"
            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 flex items-center gap-2 text-sm">
        <i class="fas fa-sign-in-alt"></i> Clock In
    </button>
    @elseif(!$myAttendance->clock_out)
    <button onclick="handleClockOut()"
            class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 flex items-center gap-2 text-sm">
        <i class="fas fa-sign-out-alt"></i> Clock Out
    </button>
    @else
    <div class="text-sm text-green-600 flex items-center gap-2 bg-green-50 px-4 py-2 rounded-lg">
        <i class="fas fa-check-circle"></i> Done · {{ $myAttendance->getWorkingHours() }}h
    </div>
    @endif
    <a href="{{ route('attendances.my') }}"
       class="bg-teal-100 text-teal-700 px-4 py-2 rounded-lg hover:bg-teal-200 text-sm flex items-center gap-2">
        <i class="fas fa-history"></i> My Attendance
    </a>
</div>
@endif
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

    <!-- Stats -->
    <div class="grid grid-cols-5 gap-3 mb-6">
        <div class="bg-white rounded-xl p-3 text-center border-t-4 border-green-400">
            <p class="text-2xl font-bold text-green-600">{{ $stats['present'] }}</p>
            <p class="text-xs text-gray-400">Present</p>
        </div>
        <div class="bg-white rounded-xl p-3 text-center border-t-4 border-yellow-400">
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['late'] }}</p>
            <p class="text-xs text-gray-400">Late</p>
        </div>
        <div class="bg-white rounded-xl p-3 text-center border-t-4 border-red-400">
            <p class="text-2xl font-bold text-red-600">{{ $stats['absent'] }}</p>
            <p class="text-xs text-gray-400">Absent</p>
        </div>
        <div class="bg-white rounded-xl p-3 text-center border-t-4 border-blue-400">
            <p class="text-2xl font-bold text-blue-600">{{ $stats['leave'] }}</p>
            <p class="text-xs text-gray-400">Leave</p>
        </div>
        <div class="bg-white rounded-xl p-3 text-center border-t-4 border-gray-300">
            <p class="text-2xl font-bold text-gray-500">{{ $stats['not_in'] }}</p>
            <p class="text-xs text-gray-400">Not Recorded</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Attendance List -->
        <div class="lg:col-span-2">
            <!-- Date Filter -->
            <form method="GET" action="{{ route('attendances.index') }}" class="flex gap-2 mb-4">
                <input type="date" name="date" value="{{ $date }}"
                       class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                <select name="department" class="border rounded-lg px-3 py-2 text-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ $department == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
                <button class="bg-teal-600 text-white px-4 py-2 rounded-lg text-sm">Filter</button>
            </form>

            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-teal-700 text-white">
                        <tr>
                            <th class="px-4 py-3 text-left">Employee</th>
                            <th class="px-4 py-3 text-left">Clock In</th>
                            <th class="px-4 py-3 text-left">Clock Out</th>
                            <th class="px-4 py-3 text-left">Hours</th>
                            <th class="px-4 py-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($attendances as $att)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $att->employee->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $att->employee->department }}</p>
                            </td>
                            <td class="px-4 py-3 text-green-600 font-medium">
                                {{ $att->clock_in ? \Carbon\Carbon::parse($att->clock_in)->format('H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-red-500 font-medium">
                                {{ $att->clock_out ? \Carbon\Carbon::parse($att->clock_out)->format('H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $att->getWorkingHours() ? $att->getWorkingHours() . 'h' : '-' }}
                            </td>
                            <td class="px-4 py-3">
                                @php $statusColors = ['Present'=>'bg-green-100 text-green-700','Late'=>'bg-yellow-100 text-yellow-700','Absent'=>'bg-red-100 text-red-700','Leave'=>'bg-blue-100 text-blue-700']; @endphp
                                <span class="px-2 py-0.5 rounded-full text-xs {{ $statusColors[$att->status] ?? '' }}">
                                    {{ $att->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">No attendance records for this date.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Manual Entry -->
        @can('manage attendance')
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">
                <i class="fas fa-edit text-teal-600"></i> Manual Entry
            </h3>
            <form method="POST" action="{{ route('attendances.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Employee *</label>
                    <select name="employee_id" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400" required>
                        <option value="">-- Select --</option>
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Date *</label>
                    <input type="date" name="date" value="{{ $date }}"
                           class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400" required>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Status *</label>
                    <select name="status" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400" required>
                        <option value="Present">Present</option>
                        <option value="Late">Late</option>
                        <option value="Absent">Absent</option>
                        <option value="Leave">Leave</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Clock In</label>
                        <input type="time" name="clock_in"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Clock Out</label>
                        <input type="time" name="clock_out"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Notes</label>
                    <input type="text" name="notes" placeholder="e.g. Medical leave"
                           class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                </div>
                <button type="submit"
                        class="w-full bg-teal-600 text-white py-2 rounded-lg hover:bg-teal-700 text-sm font-semibold">
                    Save Attendance
                </button>
            </form>
        </div>
        @endcan
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
let currentLat = null, currentLon = null;
window.addEventListener('load', function() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            pos => { currentLat = pos.coords.latitude; currentLon = pos.coords.longitude; },
            err => console.log('GPS error:', err)
        );
    }
});

function handleClockIn() {
    if (!currentLat) { alert('Please enable GPS first!'); return; }
    fetch('{{ route("attendances.clock-in") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ latitude: currentLat, longitude: currentLon }),
    }).then(r => r.json()).then(data => { alert(data.message); if (data.success) location.reload(); });
}

function handleClockOut() {
    if (!currentLat) { alert('Please enable GPS first!'); return; }
    fetch('{{ route("attendances.clock-out") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ latitude: currentLat, longitude: currentLon }),
    }).then(r => r.json()).then(data => { alert(data.message); if (data.success) location.reload(); });
}
</script>
</body>
</html>