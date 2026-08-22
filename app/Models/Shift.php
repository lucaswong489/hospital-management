<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'employee_id', 'shift_date', 'shift_type', 'start_time', 'end_time',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}