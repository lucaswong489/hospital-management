<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SummarySheet implements FromArray, WithTitle, ShouldAutoSize
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return 'Summary';
    }

    public function array(): array
    {
        $stats = $this->data['stats'];

        return [
            ['Hospital Management System - Analytics Report'],
            ['Period', $this->data['label']],
            ['Date Range', $this->data['start']->format('d M Y') . ' - ' . $this->data['end']->format('d M Y')],
            [],
            ['Metric', 'Value', 'Change vs Prior Period'],
            ['New Patients', $stats['new_patients']['value'], $stats['new_patients']['change'] . '%'],
            ['Appointments', $stats['appointments']['value'], $stats['appointments']['change'] . '%'],
            ['Revenue (RM)', number_format($stats['revenue']['value'], 2), $stats['revenue']['change'] . '%'],
            ['Outstanding Payments (RM, current)', number_format($stats['outstanding']['value'], 2), '-'],
            ['Low Stock Alerts (current)', $stats['low_stock']['value'], '-'],
            ['Pending Appointments (current backlog)', $stats['pending_appts']['value'], '-'],
        ];
    }
}
