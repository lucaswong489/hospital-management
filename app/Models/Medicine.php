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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function isLowStock()
    {
        return $this->stock_quantity <= $this->reorder_level;
    }

    public function isExpiringSoon()
    {
        return $this->expiry_date && $this->expiry_date <= now()->addDays(30);
    }
}