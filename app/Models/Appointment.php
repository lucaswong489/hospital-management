<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'user_id', 'appointment_date',
        'appointment_time', 'purpose', 'status', 'notes',
    ];

public function patient()
{
    return $this->belongsTo(Patient::class)->withDefault([
        'full_name' => 'Deleted Patient'
    ]);
}

    public function doctor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function vital()
    {
        return $this->hasOne(Vital::class);
    }
}