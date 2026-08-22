<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shift Schedule - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')
<div class="p-6 max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-calendar-week text-teal-600"></i> Shift Schedule
        </h2>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <!-- Week Filter -->
    <form method="GET" action="{{ route('shifts.index') }}" class="flex gap-2 mb-6">
        <input type="week" name="week" value="{{ $week }}"
               class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
        <select name="department" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept }}" {{ $department == $dept ? 'selected' : '' }}>{{ $dept }}</option>
            @endforeach
        </select>
        <button class="bg-teal-600 text-white px-4 py-2 rounded-lg text-sm">View</button>
    </form>

    <!-- Shift Legend -->
    <div class="flex gap-3 mb-4 flex-wrap">
        @foreach(['Morning'=>'bg-yellow-100 text-yellow-700','Afternoon'=>'bg-orange-100 text-orange-700','Night'=>'bg-indigo-100 text-indigo-700','Off'=>'bg-gray-100 text-gray-500'] as $type => $color)
        <span class="px-3 py-1 rounded-full text-xs {{ $color }}">{{ $type }}</span>
        @endforeach
    </div>

    <!-- Schedule Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-teal-700 text-white">
                <tr>
                    <th class="px-4 py-3 text-left w-40">Employee</th>
                    @foreach($days as $day)
                    <th class="px-2 py-3 text-center min-w-28">
                        <p class="font-semibold">{{ $day->format('D') }}</p>
                        <p class="text-xs text-teal-200">{{ $day->format('d M') }}</p>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($employees as $employee)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <p class="font-semibold text-sm">{{ $employee->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $employee->department }}</p>
                    </td>
                    @foreach($days as $day)
                    @php
                        $shift = $employee->shifts->firstWhere('shift_date', $day->format('Y-m-d'));
                        $shiftColors = ['Morning'=>'bg-yellow-100 text-yellow-700 border-yellow-300','Afternoon'=>'bg-orange-100 text-orange-700 border-orange-300','Night'=>'bg-indigo-100 text-indigo-700 border-indigo-300','Off'=>'bg-gray-100 text-gray-500 border-gray-300'];
                    @endphp
                    <td class="px-2 py-2 text-center">
                        @can('manage attendance')
                        <form method="POST" action="{{ route('shifts.store') }}">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                            <input type="hidden" name="shift_date" value="{{ $day->format('Y-m-d') }}">
                            <select name="shift_type" onchange="this.form.submit()"
                                    class="text-xs border rounded px-1 py-1 w-full focus:outline-none
                                    {{ $shift ? ($shiftColors[$shift->shift_type] ?? '') : 'bg-white' }}">
                                <option value="" {{ !$shift ? 'selected' : '' }}>—</option>
                                <option value="Morning" {{ $shift?->shift_type == 'Morning' ? 'selected' : '' }}>Morning</option>
                                <option value="Afternoon" {{ $shift?->shift_type == 'Afternoon' ? 'selected' : '' }}>Afternoon</option>
                                <option value="Night" {{ $shift?->shift_type == 'Night' ? 'selected' : '' }}>Night</option>
                                <option value="Off" {{ $shift?->shift_type == 'Off' ? 'selected' : '' }}>Off</option>
                            </select>
                        </form>
                        @else
                        @if($shift)
                        <span class="px-2 py-1 rounded text-xs {{ $shiftColors[$shift->shift_type] ?? '' }}">
                            {{ $shift->shift_type }}
                        </span>
                        @else
                        <span class="text-gray-300">—</span>
                        @endif
                        @endcan
                    </td>
                    @endforeach
                </tr>
                @empty
                <tr>
                    <td colspan="{{ count($days) + 1 }}" class="px-4 py-8 text-center text-gray-400">
                        No employees found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</body>
</html>