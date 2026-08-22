<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'bill_number', 'patient_id', 'user_id', 'appointment_id',
        'total_amount', 'discount', 'tax', 'grand_total',
        'payment_method', 'status', 'notes',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function items()
    {
        return $this->hasMany(BillItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public static function generateBillNumber()
    {
        $last = self::orderBy('id', 'desc')->first();
        $number = $last ? (int) substr($last->bill_number, 4) + 1 : 1;
        return 'BILL' . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}