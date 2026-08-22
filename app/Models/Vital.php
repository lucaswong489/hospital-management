<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vital extends Model
{
    protected $fillable = [
        'patient_id', 'appointment_id', 'recorded_by',
        'blood_pressure_systolic', 'blood_pressure_diastolic',
        'temperature', 'heart_rate', 'weight', 'height', 'bmi',
        'oxygen_saturation', 'status', 'notes',
    ];

public function patient()
{
    return $this->belongsTo(Patient::class)->withDefault([
        'full_name' => 'Deleted Patient'
    ]);
}

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Auto calculate BMI
    public static function calculateBMI($weight, $height)
    {
        if ($weight && $height && $height > 0) {
            $heightInMeters = $height / 100;
            return round($weight / ($heightInMeters * $heightInMeters), 1);
        }
        return null;
    }

    // BMI Status
    public function getBMIStatus()
    {
        if (!$this->bmi) return null;
        if ($this->bmi < 18.5) return ['label' => 'Underweight', 'color' => 'text-blue-600'];
        if ($this->bmi < 25) return ['label' => 'Normal', 'color' => 'text-green-600'];
        if ($this->bmi < 30) return ['label' => 'Overweight', 'color' => 'text-yellow-600'];
        return ['label' => 'Obese', 'color' => 'text-red-600'];
    }

    // Blood Pressure Status
    public function getBPStatus()
    {
        if (!$this->blood_pressure_systolic) return null;
        $sys = $this->blood_pressure_systolic;
        if ($sys < 120) return ['label' => 'Normal', 'color' => 'text-green-600'];
        if ($sys < 130) return ['label' => 'Elevated', 'color' => 'text-yellow-600'];
        if ($sys < 140) return ['label' => 'High Stage 1', 'color' => 'text-orange-600'];
        return ['label' => 'High Stage 2', 'color' => 'text-red-600'];
    }
}