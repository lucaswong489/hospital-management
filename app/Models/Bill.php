<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'bill_number', 'patient_id', 'user_id',
        'total_amount', 'payment_method', 'status',
    ];
}