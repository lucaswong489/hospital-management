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
        'patient_type', 'admission_date', 'discharge_date', 'ward', 'bed_number',
    ];

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class)->latest();
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class)->latest();
    }

    public function bills()
    {
        return $this->hasMany(Bill::class)->latest();
    }

    public function vitals()
{
    return $this->hasMany(Vital::class)->latest();
}

    public function labTests()
{
    return $this->hasMany(LabTest::class)->latest();
}

    public function documents()
    {
        return $this->hasMany(PatientDocument::class)->latest();
    }
}