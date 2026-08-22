<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DoctorWorkloadSheet implements FromArray, WithTitle, ShouldAutoSize
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return 'Doctor Workload';
    }

    public function array(): array
    {
        $rows = [['Doctor', 'Appointments Handled']];

        foreach ($this->data['doctorWorkload'] as $row) {
            $rows[] = [$row['name'], $row['count']];
        }

        return $rows;
    }
}
