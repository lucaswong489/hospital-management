<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Employee;
use App\Models\Bill;
use App\Models\Queue;

class DashboardController extends Controller
{
    public function admin()
    {
        $data = [
            'total_patients'     => Patient::count(),
            'total_appointments' => Appointment::count(),
            'total_employees'    => Employee::count(),
            'total_medicines'    => Medicine::count(),
            'total_bills'        => Bill::count(),
            'low_stock'          => Medicine::whereColumn('stock_quantity', '<=', 'reorder_level')->count(),
        ];
        return view('dashboard.admin', compact('data'));
    }

    public function doctor()
    {
        $user = auth()->user();
        $data = [
            'my_appointments' => Appointment::where('user_id', $user->id)
                                    ->whereDate('appointment_date', today())
                                    ->count(),
            'total_records'   => MedicalRecord::where('user_id', $user->id)->count(),
        ];
        return view('dashboard.doctor', compact('data'));
    }

    public function nurse()
    {
        $data = [
            'total_patients'    => Patient::count(),
            'today_appointments'=> Appointment::whereDate('appointment_date', today())->count(),
            'walkin_queue'      => Queue::whereDate('queue_date', today())
                                ->whereNull('appointment_id')->count(),
        ];
        return view('dashboard.nurse', compact('data'));
    }

    public function pharmacist()
    {
        $data = [
            'total_medicines' => Medicine::count(),
            'low_stock'       => Medicine::whereColumn('stock_quantity', '<=', 'reorder_level')->count(),
            'expiring_soon'   => Medicine::whereDate('expiry_date', '<=', now()->addDays(30))->count(),
        ];
        return view('dashboard.pharmacist', compact('data'));
    }

    public function hr()
    {
        $data = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'Active')->count(),
        ];
        return view('dashboard.hr', compact('data'));
    }

    public function receptionist()
    {
        $data = [
            'total_patients'     => Patient::count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'pending_appointments' => Appointment::where('status', 'Pending')->count(),
        ];
        return view('dashboard.receptionist', compact('data'));
    }
}