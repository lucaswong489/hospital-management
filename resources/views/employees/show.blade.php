<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Profile - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')
<div class="p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">Employee Profile</h2>
        <div class="flex gap-2">
            @can('edit employees')
            <a href="{{ route('employees.edit', $employee) }}"
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            @endcan
            <a href="{{ route('employees.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">← Back</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Profile Card -->
        <div class="bg-white rounded-xl shadow-sm p-6 text-center">
            <div class="w-20 h-20 bg-teal-600 rounded-full flex items-center justify-center mx-auto mb-3 text-white text-3xl font-bold">
                {{ strtoupper(substr($employee->user->name, 0, 1)) }}
            </div>
            <h3 class="text-xl font-bold">{{ $employee->user->name }}</h3>
            <p class="text-teal-600 font-mono font-semibold mt-1">{{ $employee->employee_id }}</p>
            <p class="text-gray-500 text-sm mt-1">{{ $employee->position }}</p>
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm
                {{ $employee->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ $employee->status }}
            </span>

            <div class="mt-4 pt-4 border-t text-sm space-y-2 text-left">
                <div class="flex justify-between">
                    <span class="text-gray-400">Department</span>
                    <span class="font-semibold">{{ $employee->department }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Phone</span>
                    <span class="font-semibold">{{ $employee->phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Join Date</span>
                    <span class="font-semibold">{{ \Carbon\Carbon::parse($employee->join_date)->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Basic Salary</span>
                    <span class="font-semibold text-teal-600">RM {{ number_format($employee->basic_salary, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Email</span>
                    <span class="font-semibold text-xs">{{ $employee->user->email }}</span>
                </div>
            </div>
        </div>

        <!-- Right side -->
        <div class="lg:col-span-2 space-y-4">

            <!-- This Month Attendance -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-700">
                        <i class="fas fa-calendar-check text-teal-600"></i>
                        This Month Attendance
                    </h3>
                    <a href="{{ route('attendances.history', $employee) }}"
                       class="text-teal-600 text-sm hover:underline">View Full History →</a>
                </div>
                <div class="grid grid-cols-4 gap-3">
                    <div class="text-center p-3 bg-green-50 rounded-lg">
                        <p class="text-2xl font-bold text-green-600">{{ $attendanceStats['present'] }}</p>
                        <p class="text-xs text-gray-400">Present</p>
                    </div>
                    <div class="text-center p-3 bg-yellow-50 rounded-lg">
                        <p class="text-2xl font-bold text-yellow-600">{{ $attendanceStats['late'] }}</p>
                        <p class="text-xs text-gray-400">Late</p>
                    </div>
                    <div class="text-center p-3 bg-red-50 rounded-lg">
                        <p class="text-2xl font-bold text-red-600">{{ $attendanceStats['absent'] }}</p>
                        <p class="text-xs text-gray-400">Absent</p>
                    </div>
                    <div class="text-center p-3 bg-blue-50 rounded-lg">
                        <p class="text-2xl font-bold text-blue-600">{{ $attendanceStats['leave'] }}</p>
                        <p class="text-xs text-gray-400">Leave</p>
                    </div>
                </div>
            </div>

            <!-- Recent Payroll -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-semibold text-gray-700">
                        <i class="fas fa-money-bill-wave text-teal-600"></i> Recent Payroll
                    </h3>
                    <a href="{{ route('payrolls.index') }}" class="text-teal-600 text-sm hover:underline">View All →</a>
                </div>
                @forelse($employee->payrolls->take(3) as $payroll)
                <div class="flex items-center justify-between p-3 border-b last:border-0 hover:bg-gray-50">
                    <div>
                        <p class="font-semibold text-sm">
                            {{ \App\Models\Payroll::getMonthName($payroll->month) }} {{ $payroll->year }}
                        </p>
                        <p class="text-xs text-gray-400">
                            Basic: RM {{ number_format($payroll->basic_salary, 2) }} ·
                            OT: RM {{ number_format($payroll->overtime_pay, 2) }} ·
                            Deduct: RM {{ number_format($payroll->deductions, 2) }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <p class="font-bold text-teal-600">RM {{ number_format($payroll->net_salary, 2) }}</p>
                        <span class="px-2 py-0.5 rounded-full text-xs
                            {{ $payroll->status === 'Paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $payroll->status }}
                        </span>
                        <a href="{{ route('payrolls.payslip', $payroll) }}" target="_blank"
                           class="text-xs text-blue-600 hover:underline">Payslip</a>
                    </div>
                </div>
                @empty
                <p class="text-center text-gray-400 py-4 text-sm">No payroll records yet</p>
                @endforelse
            </div>

            <!-- Upcoming Shifts -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-700 mb-3">
                    <i class="fas fa-clock text-teal-600"></i> Upcoming Shifts
                </h3>
                @php
                    $upcomingShifts = $employee->shifts()
                        ->where('shift_date', '>=', today())
                        ->orderBy('shift_date')
                        ->take(5)
                        ->get();
                @endphp
                @forelse($upcomingShifts as $shift)
                <div class="flex items-center gap-3 py-2 border-b last:border-0">
                    <div class="w-16 text-center">
                        <p class="text-xs font-bold text-gray-600">{{ \Carbon\Carbon::parse($shift->shift_date)->format('d M') }}</p>
                        <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($shift->shift_date)->format('D') }}</p>
                    </div>
                    @php
                        $shiftColors = ['Morning'=>'bg-yellow-100 text-yellow-700','Afternoon'=>'bg-orange-100 text-orange-700','Night'=>'bg-indigo-100 text-indigo-700','Off'=>'bg-gray-100 text-gray-500'];
                    @endphp
                    <span class="px-2 py-1 rounded text-xs {{ $shiftColors[$shift->shift_type] ?? '' }}">
                        {{ $shift->shift_type }}
                    </span>
                    <span class="text-xs text-gray-400">{{ $shift->start_time }} - {{ $shift->end_time }}</span>
                </div>
                @empty
                <p class="text-center text-gray-400 py-3 text-sm">No upcoming shifts</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
</body>
</html>