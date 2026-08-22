<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RevenueSheet implements FromArray, WithTitle, ShouldAutoSize
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return 'Revenue';
    }

    public function array(): array
    {
        $rows = [
            ['Revenue Trend'],
            ['Period', 'Revenue (RM)'],
        ];

        foreach ($this->data['revenueTrend'] as $point) {
            $rows[] = [$point['label'], number_format($point['total'], 2)];
        }

        $rows[] = [];
        $rows[] = ['Payment Method Split'];
        $rows[] = ['Method', 'Amount (RM)'];

        foreach ($this->data['paymentMethodSplit'] as $method => $amount) {
            $rows[] = [$method, number_format($amount, 2)];
        }

        return $rows;
    }
}
