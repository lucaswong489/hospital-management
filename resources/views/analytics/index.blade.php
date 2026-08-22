@extends('layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
@php
    $periods = [
        'this_month'    => 'This Month',
        'last_month'    => 'Last Month',
        'last_6_months' => 'Last 6 Months',
        'this_year'     => 'This Year',
    ];
    $badge = fn ($change) => $change > 0 ? 'text-green-600' : ($change < 0 ? 'text-red-600' : 'text-gray-400');
    $arrow = fn ($change) => $change > 0 ? '▲' : ($change < 0 ? '▼' : '–');

    // Exports must reflect exactly the period currently on screen.
    $exportParams = ['period' => $period];
    if ($period === 'custom') {
        $exportParams['start_date'] = $start->format('Y-m-d');
        $exportParams['end_date'] = $end->format('Y-m-d');
    }
@endphp

<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-chart-bar text-blue-600"></i> Analytics Dashboard
            </h2>
            <p class="text-gray-500 text-sm mt-1">
                Showing <strong>{{ $label }}</strong> &middot; {{ $start->format('d M Y') }} &ndash; {{ $end->format('d M Y') }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('analytics.export.pdf', $exportParams) }}"
               class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700 flex items-center gap-2">
                <i class="fas fa-file-pdf"></i> Download PDF Report
            </a>
            <a href="{{ route('analytics.export.excel', $exportParams) }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 flex items-center gap-2">
                <i class="fas fa-file-excel"></i> Download Excel
            </a>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap items-center gap-2">
        <span class="text-xs font-semibold text-gray-400 uppercase mr-1">Period:</span>

        @foreach($periods as $key => $lbl)
        <a href="{{ route('analytics.index', ['period' => $key]) }}"
           class="px-3 py-1.5 text-sm rounded-lg border {{ $period === $key ? 'bg-blue-600 text-white border-blue-600 font-semibold' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50' }}">
            {{ $lbl }}
        </a>
        @endforeach

        <form method="GET" action="{{ route('analytics.index') }}" class="flex flex-wrap items-center gap-2 ml-auto">
            <input type="hidden" name="period" value="custom">
            <input type="date" name="start_date" value="{{ $period === 'custom' ? $start->format('Y-m-d') : '' }}"
                   class="border rounded-lg px-2 py-1.5 text-sm w-full sm:w-auto">
            <span class="text-gray-400 text-sm">to</span>
            <input type="date" name="end_date" value="{{ $period === 'custom' ? $end->format('Y-m-d') : '' }}"
                   class="border rounded-lg px-2 py-1.5 text-sm w-full sm:w-auto">
            <button type="submit"
                    class="px-3 py-1.5 text-sm rounded-lg border {{ $period === 'custom' ? 'bg-blue-600 text-white border-blue-600 font-semibold' : 'bg-gray-100 text-gray-700 border-gray-200 hover:bg-gray-200' }}">
                <i class="fas fa-calendar-alt text-xs"></i> Custom
            </button>
        </form>
    </div>

    <!-- TOP: Stat Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
            <p class="text-gray-500 text-xs">New Patients</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['new_patients']['value'] }}</p>
            <p class="text-xs {{ $badge($stats['new_patients']['change']) }}">
                {{ $arrow($stats['new_patients']['change']) }} {{ abs($stats['new_patients']['change']) }}% vs prior period
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <p class="text-gray-500 text-xs">Appointments</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['appointments']['value'] }}</p>
            <p class="text-xs {{ $badge($stats['appointments']['change']) }}">
                {{ $arrow($stats['appointments']['change']) }} {{ abs($stats['appointments']['change']) }}% vs prior period
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-indigo-500">
            <p class="text-gray-500 text-xs">Revenue (Paid)</p>
            <p class="text-2xl font-bold text-indigo-600">RM {{ number_format($stats['revenue']['value'], 0) }}</p>
            <p class="text-xs {{ $badge($stats['revenue']['change']) }}">
                {{ $arrow($stats['revenue']['change']) }} {{ abs($stats['revenue']['change']) }}% vs prior period
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-red-500">
            <p class="text-gray-500 text-xs">Outstanding</p>
            <p class="text-2xl font-bold text-red-600">RM {{ number_format($stats['outstanding']['value'], 0) }}</p>
            <p class="text-xs text-gray-400">current, all unpaid bills</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-yellow-500">
            <p class="text-gray-500 text-xs">Low Stock Alerts</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['low_stock']['value'] }}</p>
            <p class="text-xs text-gray-400">current stock levels</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-purple-500">
            <p class="text-gray-500 text-xs">Pending Appointments</p>
            <p class="text-2xl font-bold text-purple-600">{{ $stats['pending_appts']['value'] }}</p>
            <p class="text-xs text-gray-400">current backlog</p>
        </div>

    </div>

    <!-- MIDDLE: Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-line text-blue-600"></i> Patient &amp; Appointment Trend
            </h3>
            <canvas id="trendChart" height="220"></canvas>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-pie text-green-600"></i> Appointment Status Distribution
            </h3>
            @if($statusBreakdown->sum() === 0)
                <p class="text-center text-gray-400 py-10 text-sm">No appointments in this period</p>
            @else
                <canvas id="statusChart" height="220"></canvas>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-user-md text-teal-600"></i> Doctor Workload
            </h3>
            @if($doctorWorkload->isEmpty())
                <p class="text-center text-gray-400 py-10 text-sm">No appointments in this period</p>
            @else
                <canvas id="doctorChart" height="220"></canvas>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-money-bill-wave text-indigo-600"></i> Revenue Trend
            </h3>
            <canvas id="revenueChart" height="220"></canvas>
        </div>

    </div>

    <!-- BOTTOM: Operational Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-red-600"></i> Low-Stock Medicines
            </h3>
            @if($lowStockMedicines->isEmpty())
                <p class="text-center text-gray-400 py-6 text-sm">No low-stock medicines &#127881;</p>
            @else
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-500 text-xs border-b">
                            <th class="pb-2 text-left">Medicine</th>
                            <th class="pb-2 text-right">Stock</th>
                            <th class="pb-2 text-right">Reorder At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($lowStockMedicines as $m)
                        <tr>
                            <td class="py-2">
                                <p class="font-medium">{{ $m->name }}</p>
                                <p class="text-xs text-gray-400">{{ $m->medicine_code }}</p>
                            </td>
                            <td class="py-2 text-right">
                                <span class="px-2 py-0.5 rounded-full text-xs {{ $m->stock_quantity == 0 ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $m->stock_quantity }} {{ $m->unit }}
                                </span>
                            </td>
                            <td class="py-2 text-right text-gray-500">{{ $m->reorder_level }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-user-clock text-blue-600"></i> Staff Attendance Summary
            </h3>
            @if($attendanceTotal === 0)
                <p class="text-center text-gray-400 py-6 text-sm">No attendance records in this period</p>
            @else
                @php
                    $attColors = ['Present' => 'bg-green-500', 'Late' => 'bg-yellow-500', 'Absent' => 'bg-red-500', 'Leave' => 'bg-gray-400'];
                @endphp
                <div class="space-y-3">
                    @foreach($attendanceBreakdown as $status => $pct)
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-600">{{ $status }}</span>
                            <span class="font-semibold">{{ $pct }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="{{ $attColors[$status] }} h-2 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400 mt-3">{{ $attendanceTotal }} attendance records in this period</p>
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-credit-card text-purple-600"></i> Payment Method Split
            </h3>
            @if($paymentMethodSplit->isEmpty())
                <p class="text-center text-gray-400 py-6 text-sm">No paid bills in this period</p>
            @else
                @php $totalPaid = $paymentMethodSplit->sum(); @endphp
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-500 text-xs border-b">
                            <th class="pb-2 text-left">Method</th>
                            <th class="pb-2 text-right">Amount (RM)</th>
                            <th class="pb-2 text-right">Share</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($paymentMethodSplit as $method => $amount)
                        <tr>
                            <td class="py-2">{{ $method }}</td>
                            <td class="py-2 text-right font-medium">{{ number_format($amount, 2) }}</td>
                            <td class="py-2 text-right text-gray-500">{{ $totalPaid > 0 ? round($amount / $totalPaid * 100, 1) : 0 }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
(function () {
    const trendLabels = @json($patientTrend->pluck('label'));
    const patientData  = @json($patientTrend->pluck('count'));
    const apptData     = @json($appointmentTrend->pluck('count'));

    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [
                { label: 'New Patients', data: patientData, borderColor: '#2563eb', backgroundColor: '#2563eb22', tension: 0.3, fill: true },
                { label: 'Appointments', data: apptData, borderColor: '#16a34a', backgroundColor: '#16a34a22', tension: 0.3, fill: true },
            ],
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { y: { beginAtZero: true } } },
    });

    @if($statusBreakdown->sum() > 0)
    const statusLabels = @json($statusBreakdown->keys());
    const statusData    = @json($statusBreakdown->values());

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                backgroundColor: ['#eab308', '#16a34a', '#2563eb', '#dc2626'],
            }],
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } },
    });
    @endif

    @if($doctorWorkload->isNotEmpty())
    const doctorLabels = @json($doctorWorkload->pluck('name'));
    const doctorData    = @json($doctorWorkload->pluck('count'));

    new Chart(document.getElementById('doctorChart'), {
        type: 'bar',
        data: {
            labels: doctorLabels,
            datasets: [{ label: 'Appointments Handled', data: doctorData, backgroundColor: '#0d9488' }],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
    @endif

    const revenueLabels = @json($revenueTrend->pluck('label'));
    const revenueData    = @json($revenueTrend->pluck('total'));

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: revenueLabels,
            datasets: [{ label: 'Revenue (RM)', data: revenueData, backgroundColor: '#4f46e5' }],
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } },
    });
})();
</script>
@endsection
