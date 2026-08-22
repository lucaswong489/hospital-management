<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AppointmentsSheet implements FromArray, WithTitle, ShouldAutoSize
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return 'Appointments';
    }

    public function array(): array
    {
        $rows = [
            ['Appointment Status Breakdown'],
            ['Status', 'Count'],
        ];

        foreach ($this->data['statusBreakdown'] as $status => $count) {
            $rows[] = [$status, $count];
        }

        $rows[] = [];
        $rows[] = ['Appointment Trend'];
        $rows[] = ['Period', 'Appointments'];

        foreach ($this->data['appointmentTrend'] as $point) {
            $rows[] = [$point['label'], $point['count']];
        }

        return $rows;
    }
}
