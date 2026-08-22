<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabTestResult extends Model
{
    protected $fillable = [
        'lab_test_id', 'parameter', 'value',
        'unit', 'reference_range', 'status',
    ];

    public function labTest()
    {
        return $this->belongsTo(LabTest::class);
    }
}