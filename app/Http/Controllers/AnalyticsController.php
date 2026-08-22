<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Medicine;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AnalyticsReportExport;

class AnalyticsController extends Controller
{
    protected const PERIODS = ['this_month', 'last_month', 'last_6_months', 'this_year', 'custom'];

    public function index(Request $request)
    {
        return view('analytics.index', $this->reportData($request));
    }

    public function exportPdf(Request $request)
    {
        $data = $this->reportData($request);

        $pdf = Pdf::loadView('analytics.report-pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download('Analytics_Report_' . $data['period'] . '_' . now()->format('Ymd_His') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $data = $this->reportData($request);

        $filename = 'Analytics_Report_' . $data['period'] . '_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new AnalyticsReportExport($data), $filename);
    }

    /**
     * Build every stat/chart/table dataset for the selected period, exactly once.
     * Shared by the dashboard view, the PDF export, and the Excel export so none
     * of them duplicate the underlying query/calculation logic.
     */
    private function reportData(Request $request): array
    {
        [$period, $start, $end, $prevStart, $prevEnd, $label] = $this->resolvePeriod($request);
        [$buckets, $daily] = $this->buildTrendBuckets($start, $end);
        $bucketFormat = $daily ? 'Y-m-d' : 'Y-m';

        // ---- Fetch each dataset for the selected period exactly once; every stat card,
        // chart, and table below is derived from these three collections in memory ----
        $patientsInRange = Patient::whereBetween('created_at', [$start, $end])->get(['created_at']);

        $appointmentsInRange = Appointment::with(['doctor:id,name'])
            ->whereBetween('appointment_date', [$start->toDateString(), $end->toDateString()])
            ->get(['id', 'user_id', 'appointment_date', 'status']);

        $paidBillsInRange = Bill::where('status', 'Paid')
            ->whereBetween('created_at', [$start, $end])
            ->get(['created_at', 'grand_total', 'payment_method']);

        // ---- Prior-period comparison figures (lightweight aggregate queries only) ----
        $newPatientsPrev = Patient::whereBetween('created_at', [$prevStart, $prevEnd])->count();
        $appointmentsPrev = Appointment::whereBetween('appointment_date', [$prevStart->toDateString(), $prevEnd->toDateString()])->count();
        $revenuePrev = (float) Bill::where('status', 'Paid')->whereBetween('created_at', [$prevStart, $prevEnd])->sum('grand_total');

        // Current-state metrics (not period-bound — these reflect right now, not the selected range)
        $outstandingPayments = (float) Bill::where('status', 'Unpaid')->sum('grand_total');
        $lowStockCount       = Medicine::whereColumn('stock_quantity', '<=', 'reorder_level')->count();
        $pendingAppointments = Appointment::where('status', 'Pending')->count();

        $newPatients  = $patientsInRange->count();
        $appointments = $appointmentsInRange->count();
        $revenue      = (float) $paidBillsInRange->sum('grand_total');

        $stats = [
            'new_patients'     => ['value' => $newPatients, 'change' => $this->pctChange($newPatients, $newPatientsPrev)],
            'appointments'     => ['value' => $appointments, 'change' => $this->pctChange($appointments, $appointmentsPrev)],
            'revenue'          => ['value' => $revenue, 'change' => $this->pctChange($revenue, $revenuePrev)],
            'outstanding'      => ['value' => $outstandingPayments],
            'low_stock'        => ['value' => $lowStockCount],
            'pending_appts'    => ['value' => $pendingAppointments],
        ];

        // ---- Appointment status breakdown (selected period) ----
        $statusCounts = $appointmentsInRange->groupBy('status')->map->count();
        $statusBreakdown = collect(['Pending', 'Confirmed', 'Completed', 'Cancelled'])
            ->mapWithKeys(fn ($s) => [$s => $statusCounts->get($s, 0)]);

        // ---- Trends (patients / appointments / revenue) over the selected period ----
        // Group once per dataset, then look each bucket up — avoids re-scanning the
        // whole collection for every bucket (O(n) instead of O(buckets × n)).
        $patientsByBucket = $patientsInRange->groupBy(fn ($p) => $p->created_at->format($bucketFormat));
        $appointmentsByBucket = $appointmentsInRange->groupBy(fn ($a) => Carbon::parse($a->appointment_date)->format($bucketFormat));
        $billsByBucket = $paidBillsInRange->groupBy(fn ($b) => $b->created_at->format($bucketFormat));

        $patientTrend = $buckets->map(fn ($b) => [
            'label' => $b['label'],
            'count' => $patientsByBucket->get($b['key'], collect())->count(),
        ]);

        $appointmentTrend = $buckets->map(fn ($b) => [
            'label' => $b['label'],
            'count' => $appointmentsByBucket->get($b['key'], collect())->count(),
        ]);

        $revenueTrend = $buckets->map(fn ($b) => [
            'label' => $b['label'],
            'total' => (float) $billsByBucket->get($b['key'], collect())->sum('grand_total'),
        ]);

        // ---- Doctor workload (selected period) ----
        $doctorWorkload = $appointmentsInRange->groupBy('user_id')
            ->map(fn ($group) => [
                'name'  => $group->first()->doctor->name ?? 'Unknown',
                'count' => $group->count(),
            ])
            ->sortByDesc('count')
            ->take(8)
            ->values();

        // ---- Bottom tables ----
        $lowStockMedicines = Medicine::whereColumn('stock_quantity', '<=', 'reorder_level')
            ->get()
            ->sortBy(fn ($m) => $m->stock_quantity - $m->reorder_level)
            ->take(5)
            ->values();

        $attendanceInRange = Attendance::whereBetween('date', [$start->toDateString(), $end->toDateString()])->get(['status']);
        $attendanceTotal = $attendanceInRange->count();
        $attendanceByStatus = $attendanceInRange->groupBy('status');
        $attendanceBreakdown = collect(['Present', 'Late', 'Absent', 'Leave'])->mapWithKeys(fn ($s) => [
            $s => $attendanceTotal ? round($attendanceByStatus->get($s, collect())->count() / $attendanceTotal * 100, 1) : 0,
        ]);

        $paymentMethodSplit = $paidBillsInRange
            ->groupBy(fn ($b) => $b->payment_method ?? 'Unspecified')
            ->map(fn ($group) => (float) $group->sum('grand_total'));

        return compact(
            'period', 'label', 'start', 'end',
            'stats', 'statusBreakdown',
            'patientTrend', 'appointmentTrend', 'revenueTrend',
            'doctorWorkload', 'lowStockMedicines', 'attendanceBreakdown', 'attendanceTotal',
            'paymentMethodSplit'
        );
    }

    /**
     * Resolve the selected period into a [period, start, end, prevStart, prevEnd, label] tuple.
     * "prev*" is the equivalent immediately-preceding period, used for the vs-previous comparisons.
     */
    private function resolvePeriod(Request $request): array
    {
        $now = now();
        $period = $request->get('period', 'this_month');
        if (! in_array($period, self::PERIODS, true)) {
            $period = 'this_month';
        }

        switch ($period) {
            case 'last_month':
                $start = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $end = $now->copy()->subMonthNoOverflow()->endOfMonth();
                $prevStart = $now->copy()->subMonthsNoOverflow(2)->startOfMonth();
                $prevEnd = $now->copy()->subMonthsNoOverflow(2)->endOfMonth();
                $label = 'Last Month';
                break;

            case 'last_6_months':
                $start = $now->copy()->subMonthsNoOverflow(5)->startOfMonth();
                $end = $now->copy()->endOfMonth();
                $prevStart = $now->copy()->subMonthsNoOverflow(11)->startOfMonth();
                $prevEnd = $now->copy()->subMonthsNoOverflow(6)->endOfMonth();
                $label = 'Last 6 Months';
                break;

            case 'this_year':
                $start = $now->copy()->startOfYear();
                $end = $now->copy()->endOfYear();
                $prevStart = $now->copy()->subYear()->startOfYear();
                $prevEnd = $now->copy()->subYear()->endOfYear();
                $label = 'This Year';
                break;

            case 'custom':
                try {
                    $start = $request->filled('start_date')
                        ? Carbon::parse($request->string('start_date'))->startOfDay()
                        : $now->copy()->startOfMonth();
                    $end = $request->filled('end_date')
                        ? Carbon::parse($request->string('end_date'))->endOfDay()
                        : $now->copy()->endOfMonth();
                } catch (\Exception $e) {
                    $start = $now->copy()->startOfMonth();
                    $end = $now->copy()->endOfMonth();
                }
                if ($start->greaterThan($end)) {
                    [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                }
                $days = $start->diffInDays($end) + 1;
                $prevEnd = $start->copy()->subDay()->endOfDay();
                $prevStart = $prevEnd->copy()->subDays($days - 1)->startOfDay();
                $label = 'Custom Range';
                break;

            case 'this_month':
            default:
                $period = 'this_month';
                $start = $now->copy()->startOfMonth();
                $end = $now->copy()->endOfMonth();
                $prevStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
                $prevEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();
                $label = 'This Month';
                break;
        }

        return [$period, $start, $end, $prevStart, $prevEnd, $label];
    }

    /**
     * Build the trend bucket list for a date range: daily buckets for ranges of a month
     * or less, monthly buckets for anything longer (keeps charts readable either way).
     */
    private function buildTrendBuckets(Carbon $start, Carbon $end): array
    {
        $daily = $start->diffInDays($end) <= 31;
        $buckets = collect();

        if ($daily) {
            for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                $buckets->push(['key' => $d->format('Y-m-d'), 'label' => $d->format('d M')]);
            }
        } else {
            for ($m = $start->copy()->startOfMonth(); $m->lte($end); $m->addMonth()) {
                $buckets->push(['key' => $m->format('Y-m'), 'label' => $m->format('M Y')]);
            }
        }

        return [$buckets, $daily];
    }

    private function pctChange(int|float $current, int|float $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
