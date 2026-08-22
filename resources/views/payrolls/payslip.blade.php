<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print { .no-print { display:none!important; } body { print-color-adjust:exact; } }
    </style>
</head>
<body class="bg-white p-8 max-w-lg mx-auto">

    <div class="no-print mb-4 flex gap-2">
        <button onclick="window.print()"
                class="bg-teal-600 text-white px-4 py-2 rounded-lg text-sm">
            🖨️ Print Payslip
        </button>
        <a href="{{ route('payrolls.payslip.pdf', $payroll) }}"
           class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm">
            ⬇️ Download PDF
        </a>
        <a href="{{ route('payrolls.index') }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg text-sm">← Back</a>
    </div>

    <div class="border rounded-xl p-6">

        <!-- Header -->
        <div class="text-center mb-6 pb-4 border-b">
            <div class="text-3xl mb-1">🏥</div>
            <h1 class="text-xl font-bold">Hospital Management System</h1>
            <p class="text-gray-500 text-sm">PAYSLIP</p>
        </div>

        <!-- Period -->
        <div class="text-center mb-4">
            <span class="bg-teal-100 text-teal-700 px-4 py-1 rounded-full text-sm font-semibold">
                {{ \App\Models\Payroll::getMonthName($payroll->month) }} {{ $payroll->year }}
            </span>
        </div>

        <!-- Employee Info -->
        <div class="bg-gray-50 rounded-lg p-4 mb-4 text-sm">
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <p class="text-gray-400 text-xs">Employee Name</p>
                    <p class="font-bold">{{ $payroll->employee->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs">Employee ID</p>
                    <p class="font-bold">{{ $payroll->employee->employee_id }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs">Department</p>
                    <p class="font-semibold">{{ $payroll->employee->department }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-xs">Position</p>
                    <p class="font-semibold">{{ $payroll->employee->position }}</p>
                </div>
            </div>
        </div>

        <!-- Attendance Summary -->
        <div class="mb-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Attendance Summary</p>
            <div class="grid grid-cols-4 gap-2 text-center">
                <div class="bg-green-50 rounded p-2">
                    <p class="text-lg font-bold text-green-600">{{ $attendanceStats['present'] }}</p>
                    <p class="text-xs text-gray-400">Present</p>
                </div>
                <div class="bg-yellow-50 rounded p-2">
                    <p class="text-lg font-bold text-yellow-600">{{ $attendanceStats['late'] }}</p>
                    <p class="text-xs text-gray-400">Late</p>
                </div>
                <div class="bg-red-50 rounded p-2">
                    <p class="text-lg font-bold text-red-600">{{ $attendanceStats['absent'] }}</p>
                    <p class="text-xs text-gray-400">Absent</p>
                </div>
                <div class="bg-blue-50 rounded p-2">
                    <p class="text-lg font-bold text-blue-600">{{ $attendanceStats['leave'] }}</p>
                    <p class="text-xs text-gray-400">Leave</p>
                </div>
            </div>
        </div>

        <!-- Salary Breakdown -->
        <div class="mb-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Salary Breakdown</p>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between py-1 border-b border-dashed">
                    <span class="text-gray-600">Basic Salary</span>
                    <span class="font-semibold">RM {{ number_format($payroll->basic_salary, 2) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-dashed text-green-600">
                    <span>Overtime Pay</span>
                    <span class="font-semibold">+ RM {{ number_format($payroll->overtime_pay, 2) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-dashed text-red-500">
                    <span>Deductions</span>
                    <span class="font-semibold">- RM {{ number_format($payroll->deductions, 2) }}</span>
                </div>
                <div class="flex justify-between py-2 font-bold text-base border-t-2">
                    <span>NET SALARY</span>
                    <span class="text-teal-600">RM {{ number_format($payroll->net_salary, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Status -->
        <div class="text-center">
            @if($payroll->status === 'Paid')
            <div class="bg-green-100 text-green-700 rounded-lg py-2 font-bold text-sm">
                ✅ PAID
            </div>
            @else
            <div class="bg-yellow-100 text-yellow-700 rounded-lg py-2 font-bold text-sm">
                ⏳ PENDING PAYMENT
            </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="mt-6 pt-4 border-t text-center text-xs text-gray-400">
            <p>This is a computer-generated payslip.</p>
            <p>Hospital Management System · {{ now()->format('d M Y') }}</p>
        </div>
    </div>
</body>
</html>