<?php

namespace App\Exports;

use App\Exports\Sheets\SummarySheet;
use App\Exports\Sheets\AppointmentsSheet;
use App\Exports\Sheets\RevenueSheet;
use App\Exports\Sheets\DoctorWorkloadSheet;
use App\Exports\Sheets\AttendanceSheet;
use App\Exports\Sheets\LowStockSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Wraps the report data already computed once by AnalyticsController::reportData()
 * into one workbook. No query/calculation logic is duplicated here — every sheet
 * just formats the arrays/collections it's handed.
 */
class AnalyticsReportExport implements WithMultipleSheets
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new SummarySheet($this->data),
            new AppointmentsSheet($this->data),
            new RevenueSheet($this->data),
            new DoctorWorkloadSheet($this->data),
            new AttendanceSheet($this->data),
            new LowStockSheet($this->data),
        ];
    }
}
