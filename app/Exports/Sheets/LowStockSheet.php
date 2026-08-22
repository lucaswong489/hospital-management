<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LowStockSheet implements FromArray, WithTitle, ShouldAutoSize
{
    public function __construct(protected array $data) {}

    public function title(): string
    {
        return 'Low Stock';
    }

    public function array(): array
    {
        $rows = [['Medicine', 'Code', 'Stock', 'Reorder Level']];

        foreach ($this->data['lowStockMedicines'] as $m) {
            $rows[] = [$m->name, $m->medicine_code, $m->stock_quantity, $m->reorder_level];
        }

        return $rows;
    }
}
