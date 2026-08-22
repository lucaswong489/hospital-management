<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id', 'month', 'year', 'basic_salary',
        'overtime_pay', 'deductions', 'net_salary', 'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public static function getMonthName($month)
    {
        return \Carbon\Carbon::create()->month($month)->format('F');
    }
}