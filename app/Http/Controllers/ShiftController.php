<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\Employee;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $week       = $request->get('week', now()->format('Y-W'));
        $department = $request->get('department');

        [$year, $isoWeek] = explode('-', $week);
        $startOfWeek = \Carbon\Carbon::now()->setISODate(
            (int) $year,
            (int) $isoWeek
        )->startOfWeek();
        $endOfWeek = $startOfWeek->copy()->endOfWeek();

        $employees = Employee::with(['user', 'shifts' => fn($q) =>
            $q->whereBetween('shift_date', [$startOfWeek, $endOfWeek])
        ])
        ->where('status', 'Active')
        ->when($department, fn($q) => $q->where('department', $department))
        ->get();

        $departments = Employee::distinct()->pluck('department')->filter();
        $days = collect();
        for ($i = 0; $i < 7; $i++) {
            $days->push($startOfWeek->copy()->addDays($i));
        }

        return view('shifts.index', compact('employees', 'days', 'week', 'departments', 'department'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'shift_date'  => 'required|date',
            'shift_type'  => 'required|in:Morning,Afternoon,Night,Off',
        ]);

        $times = [
            'Morning'   => ['08:00', '16:00'],
            'Afternoon' => ['14:00', '22:00'],
            'Night'     => ['22:00', '06:00'],
            'Off'       => ['00:00', '00:00'],
        ];

        Shift::updateOrCreate(
            [
                'employee_id' => $request->employee_id,
                'shift_date'  => $request->shift_date,
            ],
            [
                'shift_type' => $request->shift_type,
                'start_time' => $times[$request->shift_type][0],
                'end_time'   => $times[$request->shift_type][1],
            ]
        );

        return back()->with('success', 'Shift updated!');
    }
}