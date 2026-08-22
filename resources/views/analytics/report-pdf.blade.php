<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Analytics Report</title>
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 11px; color: #1f2937; margin: 0; padding: 20px; }
    .header { text-align: center; border-bottom: 2px solid #2563eb; padding-bottom: 12px; margin-bottom: 16px; }
    .header h1 { font-size: 18px; color: #2563eb; margin: 0 0 4px; }
    .header p { margin: 0; color: #6b7280; font-size: 11px; }

    h2.section { font-size: 12px; color: #374151; background: #f3f4f6; padding: 6px 8px; margin: 16px 0 8px; border-left: 3px solid #2563eb; }

    table.kpi { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
    table.kpi td { border: 1px solid #e5e7eb; padding: 6px 8px; }
    table.kpi .label { color: #6b7280; width: 45%; }
    table.kpi .value { font-weight: bold; text-align: right; }

    table.data { width: 100%; border-collapse: collapse; }
    table.data th { background: #2563eb; color: #fff; text-align: left; padding: 5px 8px; font-size: 10px; text-transform: uppercase; }
    table.data td { border-bottom: 1px solid #e5e7eb; padding: 5px 8px; }
    table.data .num { text-align: right; }
    table.data tr:nth-child(even) td { background: #f9fafb; }

    .empty { color: #9ca3af; font-style: italic; padding: 6px 8px; }

    .footer { text-align: center; border-top: 1px solid #e5e7eb; padding-top: 8px; margin-top: 20px; color: #9ca3af; font-size: 9px; }
</style>
</head>
<body>

    <div class="header">
        <h1>Hospital Management System</h1>
        <p>Analytics / Management Report</p>
        <p>{{ $label }} &middot; {{ $start->format('d M Y') }} &ndash; {{ $end->format('d M Y') }}</p>
    </div>

    <h2 class="section">Key Metrics</h2>
    <table class="kpi">
        <tr>
            <td class="label">New Patients</td>
            <td class="value">{{ $stats['new_patients']['value'] }} ({{ $stats['new_patients']['change'] }}% vs prior period)</td>
        </tr>
        <tr>
            <td class="label">Appointments</td>
            <td class="value">{{ $stats['appointments']['value'] }} ({{ $stats['appointments']['change'] }}% vs prior period)</td>
        </tr>
        <tr>
            <td class="label">Revenue (Paid)</td>
            <td class="value">RM {{ number_format($stats['revenue']['value'], 2) }} ({{ $stats['revenue']['change'] }}% vs prior period)</td>
        </tr>
        <tr>
            <td class="label">Outstanding Payments (current)</td>
            <td class="value">RM {{ number_format($stats['outstanding']['value'], 2) }}</td>
        </tr>
        <tr>
            <td class="label">Low Stock Alerts (current)</td>
            <td class="value">{{ $stats['low_stock']['value'] }}</td>
        </tr>
        <tr>
            <td class="label">Pending Appointments (current backlog)</td>
            <td class="value">{{ $stats['pending_appts']['value'] }}</td>
        </tr>
    </table>

    <h2 class="section">Appointment Status Distribution</h2>
    <table class="data">
        <thead><tr><th>Status</th><th class="num">Count</th></tr></thead>
        <tbody>
            @foreach($statusBreakdown as $status => $count)
            <tr><td>{{ $status }}</td><td class="num">{{ $count }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="section">Doctor Workload</h2>
    @if($doctorWorkload->isEmpty())
        <p class="empty">No appointments in this period.</p>
    @else
    <table class="data">
        <thead><tr><th>Doctor</th><th class="num">Appointments Handled</th></tr></thead>
        <tbody>
            @foreach($doctorWorkload as $row)
            <tr><td>{{ $row['name'] }}</td><td class="num">{{ $row['count'] }}</td></tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <h2 class="section">Revenue Trend</h2>
    <table class="data">
        <thead><tr><th>Period</th><th class="num">Revenue (RM)</th></tr></thead>
        <tbody>
            @foreach($revenueTrend as $row)
            <tr><td>{{ $row['label'] }}</td><td class="num">{{ number_format($row['total'], 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="section">Payment Method Summary</h2>
    @if($paymentMethodSplit->isEmpty())
        <p class="empty">No paid bills in this period.</p>
    @else
    <table class="data">
        <thead><tr><th>Method</th><th class="num">Amount (RM)</th></tr></thead>
        <tbody>
            @foreach($paymentMethodSplit as $method => $amount)
            <tr><td>{{ $method }}</td><td class="num">{{ number_format($amount, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <h2 class="section">Staff Attendance Summary</h2>
    @if($attendanceTotal === 0)
        <p class="empty">No attendance records in this period.</p>
    @else
    <table class="data">
        <thead><tr><th>Status</th><th class="num">Share</th></tr></thead>
        <tbody>
            @foreach($attendanceBreakdown as $status => $pct)
            <tr><td>{{ $status }}</td><td class="num">{{ $pct }}%</td></tr>
            @endforeach
        </tbody>
    </table>
    <p style="color:#9ca3af; font-size:10px; margin-top:4px;">{{ $attendanceTotal }} attendance records in this period.</p>
    @endif

    <h2 class="section">Low-Stock Medicines (current)</h2>
    @if($lowStockMedicines->isEmpty())
        <p class="empty">No low-stock medicines.</p>
    @else
    <table class="data">
        <thead><tr><th>Medicine</th><th>Code</th><th class="num">Stock</th><th class="num">Reorder At</th></tr></thead>
        <tbody>
            @foreach($lowStockMedicines as $m)
            <tr><td>{{ $m->name }}</td><td>{{ $m->medicine_code }}</td><td class="num">{{ $m->stock_quantity }}</td><td class="num">{{ $m->reorder_level }}</td></tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">
        <p>Generated by HMS Analytics &middot; {{ now()->format('d M Y, H:i') }}</p>
    </div>

</body>
</html>
