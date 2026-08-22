<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payroll - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')
<div class="p-6 max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-money-bill-wave text-teal-600"></i> Payroll Management
        </h2>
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

    <!-- Month/Year Filter -->
    <form method="GET" action="{{ route('payrolls.index') }}" class="flex gap-2 mb-6">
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
        <button class="bg-teal-600 text-white px-4 py-2 rounded-lg text-sm">View</button>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Payroll List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-teal-700 text-white">
                        <tr>
                            <th class="px-4 py-3 text-left">Employee</th>
                            <th class="px-4 py-3 text-right">Basic (RM)</th>
                            <th class="px-4 py-3 text-right">OT (RM)</th>
                            <th class="px-4 py-3 text-right">Deduct (RM)</th>
                            <th class="px-4 py-3 text-right">Net (RM)</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($payrolls as $payroll)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $payroll->employee->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $payroll->employee->position }}</p>
                            </td>
                            <td class="px-4 py-3 text-right">{{ number_format($payroll->basic_salary, 2) }}</td>
                            <td class="px-4 py-3 text-right text-green-600">{{ number_format($payroll->overtime_pay, 2) }}</td>
                            <td class="px-4 py-3 text-right text-red-500">{{ number_format($payroll->deductions, 2) }}</td>
                            <td class="px-4 py-3 text-right font-bold text-teal-600">{{ number_format($payroll->net_salary, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded-full text-xs
                                    {{ $payroll->status === 'Paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $payroll->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-1">
                                    <a href="{{ route('payrolls.payslip', $payroll) }}" target="_blank"
                                       class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs hover:bg-blue-200">
                                        <i class="fas fa-print"></i> Payslip
                                    </a>
                                    @if($payroll->status === 'Pending')
                                    <form method="POST" action="{{ route('payrolls.mark-paid', $payroll) }}">
                                        @csrf
                                        <button class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs hover:bg-green-200">
                                            Mark Paid
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                No payroll records for this month.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($payrolls->count() > 0)
                    <tfoot class="bg-gray-50 border-t-2">
                        <tr>
                            <td class="px-4 py-3 font-bold">Total</td>
                            <td class="px-4 py-3 text-right font-bold">RM {{ number_format($payrolls->sum('basic_salary'), 2) }}</td>
                            <td class="px-4 py-3 text-right font-bold text-green-600">RM {{ number_format($payrolls->sum('overtime_pay'), 2) }}</td>
                            <td class="px-4 py-3 text-right font-bold text-red-500">RM {{ number_format($payrolls->sum('deductions'), 2) }}</td>
                            <td class="px-4 py-3 text-right font-bold text-teal-600">RM {{ number_format($payrolls->sum('net_salary'), 2) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>

        <!-- Generate Payroll -->
        @can('manage payroll')
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">
                <i class="fas fa-calculator text-teal-600"></i> Generate Payroll
            </h3>
            <form method="POST" action="{{ route('payrolls.generate') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Employee *</label>
                    <select name="employee_id" class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400" required>
                        <option value="">-- Select --</option>
                        @foreach($employeesWithout as $emp)
                        <option value="{{ $emp->id }}">
                            {{ $emp->user->name }} — RM {{ number_format($emp->basic_salary, 2) }}
                        </option>
                        @endforeach
                        @if($employeesWithout->isEmpty())
                        <option disabled>All employees have payroll this month</option>
                        @endif
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Month</label>
                        <select name="month" class="w-full border rounded-lg px-2 py-2 text-sm">
                            @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('M') }}
                            </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Year</label>
                        <select name="year" class="w-full border rounded-lg px-2 py-2 text-sm">
                            @for($y = now()->year; $y >= now()->year - 2; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Overtime Pay (RM)</label>
                    <input type="number" name="overtime_pay" value="0" min="0" step="0.01"
                           class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Additional Deductions (RM)</label>
                    <input type="number" name="deductions" value="0" min="0" step="0.01"
                           class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-400">
                    <p class="text-xs text-gray-400 mt-1">Absence deductions auto-calculated</p>
                </div>
                <button type="submit"
                        class="w-full bg-teal-600 text-white py-2 rounded-lg hover:bg-teal-700 text-sm font-semibold flex items-center justify-center gap-2">
                    <i class="fas fa-calculator"></i> Generate
                </button>
            </form>
        </div>
        @endcan
    </div>
</div>
</body>
</html>