<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_id', 'full_name', 'ic_number', 'gender',
        'date_of_birth', 'phone', 'email', 'address',
        'blood_type', 'emergency_contact_name', 'emergency_contact_phone',
        'insurance_provider', 'insurance_number', 'status',
    ];
}