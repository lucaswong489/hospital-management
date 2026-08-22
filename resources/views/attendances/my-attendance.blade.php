<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Attendance - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-700 mb-6">
        <i class="fas fa-clock text-teal-600"></i> My Attendance
    </h2>

    @if(!$employee)
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
        <i class="fas fa-exclamation-triangle text-yellow-500 text-3xl mb-2"></i>
        <p class="font-semibold text-yellow-700">No employee profile linked to your account.</p>
        <p class="text-sm text-yellow-600 mt-1">Please contact HR to set up your employee profile.</p>
    </div>
    @else

    <!-- Today's Status Card -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="font-semibold text-gray-700 mb-1">Today — {{ now()->format('l, d F Y') }}</h3>
                <p class="text-sm text-gray-400">{{ $employee->position }} · {{ $employee->department }}</p>
            </div>
            @if($today)
            <span class="px-3 py-1 rounded-full text-sm font-semibold
                {{ $today->status === 'Present' ? 'bg-green-100 text-green-700' :
                   ($today->status === 'Late' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                {{ $today->status }}
            </span>
            @else
            <span class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-500">Not Recorded</span>
            @endif
        </div>

        <!-- Time Display -->
        <div class="grid grid-cols-3 gap-4 mt-4">
            <div class="text-center p-3 bg-green-50 rounded-lg">
                <p class="text-xs text-gray-400 mb-1">Clock In</p>
                <p class="text-xl font-bold text-green-600">
                    {{ $today?->clock_in ? \Carbon\Carbon::parse($today->clock_in)->format('H:i') : '--:--' }}
                </p>
            </div>
            <div class="text-center p-3 bg-red-50 rounded-lg">
                <p class="text-xs text-gray-400 mb-1">Clock Out</p>
                <p class="text-xl font-bold text-red-500">
                    {{ $today?->clock_out ? \Carbon\Carbon::parse($today->clock_out)->format('H:i') : '--:--' }}
                </p>
            </div>
            <div class="text-center p-3 bg-blue-50 rounded-lg">
                <p class="text-xs text-gray-400 mb-1">Working Hours</p>
                <p class="text-xl font-bold text-blue-600">
                    {{ $today?->getWorkingHours() ? $today->getWorkingHours() . 'h' : '--' }}
                </p>
            </div>
        </div>

        <!-- GPS Status -->
        <div id="gps-status" class="mt-4 p-3 bg-gray-50 rounded-lg text-sm flex items-center gap-2">
            <i class="fas fa-map-marker-alt text-gray-400"></i>
            <span id="gps-text" class="text-gray-500">Checking your location...</span>
        </div>

        <!-- Alert Messages -->
        <div id="alert-box" class="hidden mt-3"></div>

        <!-- Clock In/Out Buttons -->
        <div class="flex gap-3 mt-4">
            @if(!$today)
            <button id="clock-in-btn" onclick="handleClockIn()"
                    class="flex-1 bg-green-600 text-white py-3 rounded-xl font-bold hover:bg-green-700 flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i> Clock In
            </button>
            @elseif(!$today->clock_out)
            <div class="flex-1 bg-green-50 border border-green-200 rounded-xl p-3 text-center">
                <p class="text-xs text-gray-400">Clocked in at</p>
                <p class="font-bold text-green-700">{{ \Carbon\Carbon::parse($today->clock_in)->format('H:i') }}</p>
            </div>
            <button id="clock-out-btn" onclick="handleClockOut()"
                    class="flex-1 bg-red-600 text-white py-3 rounded-xl font-bold hover:bg-red-700 flex items-center justify-center gap-2">
                <i class="fas fa-sign-out-alt"></i> Clock Out
            </button>
            @else
            <div class="flex-1 bg-teal-50 border border-teal-200 rounded-xl p-4 text-center">
                <i class="fas fa-check-circle text-teal-600 text-2xl mb-1"></i>
                <p class="font-semibold text-teal-700">Attendance Complete</p>
                <p class="text-xs text-gray-400 mt-1">
                    {{ \Carbon\Carbon::parse($today->clock_in)->format('H:i') }} -
                    {{ \Carbon\Carbon::parse($today->clock_out)->format('H:i') }} ·
                    {{ $today->getWorkingHours() }}h
                </p>
            </div>
            @endif
        </div>
    </div>

    <!-- Monthly Stats -->
    <div class="grid grid-cols-4 gap-3 mb-6">
        <div class="bg-white rounded-xl p-4 text-center shadow-sm border-t-4 border-green-400">
            <p class="text-2xl font-bold text-green-600">{{ $stats['present'] }}</p>
            <p class="text-xs text-gray-400">Present</p>
        </div>
        <div class="bg-white rounded-xl p-4 text-center shadow-sm border-t-4 border-yellow-400">
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['late'] }}</p>
            <p class="text-xs text-gray-400">Late</p>
        </div>
        <div class="bg-white rounded-xl p-4 text-center shadow-sm border-t-4 border-red-400">
            <p class="text-2xl font-bold text-red-600">{{ $stats['absent'] }}</p>
            <p class="text-xs text-gray-400">Absent</p>
        </div>
        <div class="bg-white rounded-xl p-4 text-center shadow-sm border-t-4 border-blue-400">
            <p class="text-2xl font-bold text-blue-600">{{ $stats['leave'] }}</p>
            <p class="text-xs text-gray-400">Leave</p>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b flex justify-between items-center">
            <h3 class="font-semibold text-gray-700">Attendance History</h3>
            <form method="GET" action="{{ route('attendances.my') }}" class="flex gap-2">
                <select name="month" class="border rounded-lg px-2 py-1 text-sm">
                    @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('M') }}
                    </option>
                    @endfor
                </select>
                <select name="year" class="border rounded-lg px-2 py-1 text-sm">
                    @for($y = now()->year; $y >= now()->year - 2; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <button class="bg-teal-600 text-white px-3 py-1 rounded-lg text-sm">Filter</button>
            </form>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-left">Day</th>
                    <th class="px-4 py-3 text-left">Clock In</th>
                    <th class="px-4 py-3 text-left">Clock Out</th>
                    <th class="px-4 py-3 text-left">Hours</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Location</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($records as $rec)
                @php $statusColors = ['Present'=>'bg-green-100 text-green-700','Late'=>'bg-yellow-100 text-yellow-700','Absent'=>'bg-red-100 text-red-700','Leave'=>'bg-blue-100 text-blue-700']; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ \Carbon\Carbon::parse($rec->date)->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ \Carbon\Carbon::parse($rec->date)->format('D') }}</td>
                    <td class="px-4 py-3 text-green-600 font-medium">
                        {{ $rec->clock_in ? \Carbon\Carbon::parse($rec->clock_in)->format('H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3 text-red-500 font-medium">
                        {{ $rec->clock_out ? \Carbon\Carbon::parse($rec->clock_out)->format('H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ $rec->getWorkingHours() ? $rec->getWorkingHours() . 'h' : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $statusColors[$rec->status] ?? '' }}">
                            {{ $rec->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">
                        @if($rec->clock_in_latitude)
                        <i class="fas fa-map-marker-alt text-green-500"></i> GPS ✓
                        @else
                        <span class="text-gray-300">Manual</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">No records for this period.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>

<script>
let currentLat = null;
let currentLon = null;

// Get GPS on page load
window.addEventListener('load', function() {
    if (!navigator.geolocation) {
        setGpsStatus('error', 'GPS not supported by your browser.');
        return;
    }

    setGpsStatus('loading', 'Getting your location...');

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            currentLat = pos.coords.latitude;
            currentLon = pos.coords.longitude;
            setGpsStatus('success', `Location detected (±${Math.round(pos.coords.accuracy)}m accuracy)`);
        },
        function(err) {
            setGpsStatus('error', 'Unable to get location. Please enable GPS and refresh.');
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
});

function setGpsStatus(type, message) {
    const el = document.getElementById('gps-text');
    const icon = document.querySelector('#gps-status i');
    const colors = {
        loading: 'text-blue-500',
        success: 'text-green-600',
        error:   'text-red-500',
    };
    const icons = {
        loading: 'fas fa-spinner fa-spin',
        success: 'fas fa-map-marker-alt',
        error:   'fas fa-exclamation-triangle',
    };
    el.textContent = message;
    el.className = `text-sm ${colors[type]}`;
    icon.className = `${icons[type]} ${colors[type]}`;
}

function showAlert(type, message) {
    const box = document.getElementById('alert-box');
    const colors = {
        success: 'bg-green-100 border-green-400 text-green-700',
        error:   'bg-red-100 border-red-400 text-red-700',
    };
    box.innerHTML = `<div class="border px-4 py-3 rounded-lg flex items-center gap-2 ${colors[type]}">
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        ${message}
    </div>`;
    box.classList.remove('hidden');
    setTimeout(() => box.classList.add('hidden'), 5000);
}

function handleClockIn() {
    if (!currentLat || !currentLon) {
        showAlert('error', 'Please wait for GPS location to be detected.');
        return;
    }

    const btn = document.getElementById('clock-in-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

    fetch('{{ route("attendances.clock-in") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ latitude: currentLat, longitude: currentLon }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => location.reload(), 1500);
        } else {
            showAlert('error', data.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Clock In';
        }
    })
    .catch(() => {
        showAlert('error', 'Network error. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Clock In';
    });
}

function handleClockOut() {
    if (!currentLat || !currentLon) {
        showAlert('error', 'Please wait for GPS location to be detected.');
        return;
    }

    const btn = document.getElementById('clock-out-btn');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    }

    fetch('{{ route("attendances.clock-out") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ latitude: currentLat, longitude: currentLon }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => location.reload(), 1500);
        } else {
            showAlert('error', data.message);
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-sign-out-alt"></i> Clock Out';
            }
        }
    })
    .catch(() => {
        showAlert('error', 'Network error. Please try again.');
    });
}
</script>
</body>
</html>