<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance History - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')
<div class="p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-700">Attendance History</h2>
            <p class="text-sm text-gray-400">{{ $employee->user->name }} · {{ $employee->employee_id }}</p>
        </div>
        <a href="{{ route('employees.show', $employee) }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">← Back</a>
    </div>

    <!-- Month Filter -->
    <form method="GET" action="{{ route('attendances.history', $employee) }}" class="flex gap-2 mb-6">
        <select name="month" class="border rounded-lg px-3 py-2 text-sm">
            @for($m = 1; $m <= 12; $m++)
            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
            </option>
            @endfor
        </select>
        <select name="year" class="border rounded-lg px-3 py-2 text-sm">
            @for($y = now()->year; $y >= now()->year - 3; $y--)
            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <button class="bg-teal-600 text-white px-4 py-2 rounded-lg text-sm">Filter</button>
    </form>

    <!-- Stats -->
    <div class="grid grid-cols-5 gap-3 mb-6">
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-green-600">{{ $stats['present'] }}</p>
            <p class="text-xs text-gray-400">Present</p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['late'] }}</p>
            <p class="text-xs text-gray-400">Late</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-red-600">{{ $stats['absent'] }}</p>
            <p class="text-xs text-gray-400">Absent</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-blue-600">{{ $stats['leave'] }}</p>
            <p class="text-xs text-gray-400">Leave</p>
        </div>
        <div class="bg-teal-50 border border-teal-200 rounded-xl p-3 text-center">
            <p class="text-2xl font-bold text-teal-600">{{ number_format($stats['total_hours'], 1) }}h</p>
            <p class="text-xs text-gray-400">Total Hours</p>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-teal-700 text-white">
                <tr>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-left">Day</th>
                    <th class="px-4 py-3 text-left">Clock In</th>
                    <th class="px-4 py-3 text-left">Clock Out</th>
                    <th class="px-4 py-3 text-left">Hours</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Notes</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($attendances as $att)
                @php $statusColors = ['Present'=>'bg-green-100 text-green-700','Late'=>'bg-yellow-100 text-yellow-700','Absent'=>'bg-red-100 text-red-700','Leave'=>'bg-blue-100 text-blue-700']; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ \Carbon\Carbon::parse($att->date)->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ \Carbon\Carbon::parse($att->date)->format('D') }}</td>
                    <td class="px-4 py-3 text-green-600">
                        {{ $att->clock_in ? \Carbon\Carbon::parse($att->clock_in)->format('H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3 text-red-500">
                        {{ $att->clock_out ? \Carbon\Carbon::parse($att->clock_out)->format('H:i') : '-' }}
                    </td>
                    <td class="px-4 py-3 text-gray-600">
                        {{ $att->getWorkingHours() ? $att->getWorkingHours() . 'h' : '-' }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $statusColors[$att->status] ?? '' }}">
                            {{ $att->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-400">{{ $att->notes ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">No records for this period.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>