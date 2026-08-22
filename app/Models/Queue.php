<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    protected $table = 'queues';

    protected $fillable = [
        'patient_id', 'appointment_id', 'doctor_id',
        'queue_number', 'type', 'status', 'priority',
        'queue_date', 'check_in_time', 'called_time',
        'completed_time', 'notes',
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

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function vital()
    {
        return $this->hasOne(Vital::class, 'patient_id', 'patient_id')
            ->latestOfMany();
    }

    // Generate queue number
    public static function generateNumber($type = 'General')
    {
        $prefix = [
            'General'    => 'A',
            'Specialist' => 'B',
            'Emergency'  => 'E',
        ];

        $letter = $prefix[$type] ?? 'A';

        $lastQueue = self::where('queue_date', today())
            ->where('type', $type)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastQueue) {
            $lastNumber = (int) substr($lastQueue->queue_number, 1);
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }

        return $letter . $newNumber;
    }

    // Waiting time in minutes
    public function getWaitingTime()
    {
        if (!$this->check_in_time) return null;
        return now()->diffInMinutes(\Carbon\Carbon::parse($this->check_in_time));
    }
}