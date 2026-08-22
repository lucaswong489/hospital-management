<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_id', 'user_id', 'visit_date', 'symptoms',
        'diagnosis', 'treatment_plan', 'doctor_notes', 'status',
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

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function labTests()
{
    return $this->hasMany(LabTest::class);
}
}