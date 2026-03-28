<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'medicine_code', 'name', 'category', 'unit', 'price',
        'stock_quantity', 'reorder_level', 'expiry_date',
        'supplier_id', 'description', 'status',
    ];
}