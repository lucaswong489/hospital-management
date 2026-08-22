<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AttendanceSheet implements FromArray, WithTitle, ShouldAutoSize
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return 'Attendance';
    }

    public function array(): array
    {
        $rows = [['Status', 'Share (%)']];

        foreach ($this->data['attendanceBreakdown'] as $status => $pct) {
            $rows[] = [$status, $pct];
        }

        $rows[] = [];
        $rows[] = ['Total Attendance Records', $this->data['attendanceTotal']];

        return $rows;
    }
}
