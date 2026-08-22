<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id', 'date', 'clock_in', 'clock_out',
        'clock_in_latitude', 'clock_in_longitude',
        'clock_out_latitude', 'clock_out_longitude',
        'status', 'notes',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getWorkingHours()
    {
        if (!$this->clock_in || !$this->clock_out) return null;
        $in  = \Carbon\Carbon::parse($this->clock_in);
        $out = \Carbon\Carbon::parse($this->clock_out);
        return round($out->diffInMinutes($in) / 60, 2);
    }

    // Calculate distance between two GPS coordinates (Haversine formula)
    public static function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }

    // Check if within hospital radius
    public static function isWithinHospital($lat, $lon)
    {
        $hospitalLat    = config('app.hospital.latitude');
        $hospitalLon    = config('app.hospital.longitude');
        $allowedRadius  = config('app.hospital.allowed_radius');
        $distance       = self::calculateDistance($lat, $lon, $hospitalLat, $hospitalLon);
        return $distance <= $allowedRadius;
    }
}