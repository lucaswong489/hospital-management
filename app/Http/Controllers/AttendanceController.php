<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // HR view — all employees
    public function index(Request $request)
    {
        $date       = $request->get('date', today()->format('Y-m-d'));
        $department = $request->get('department');
        $search     = $request->get('search');
        $status     = $request->get('status');

        $attendances = Attendance::with(['employee.user'])
            ->whereDate('date', $date)
            ->when($department, fn($q) => $q->whereHas('employee', fn($e) => $e->where('department', $department)))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, fn($q) => $q->whereHas('employee.user', fn($u) => $u->where('name', 'like', "%$search%")))
            ->get();

        $employees   = Employee::with('user')->where('status', 'Active')->get();
        $departments = Employee::distinct()->pluck('department')->filter();

        $stats = [
            'present' => $attendances->where('status', 'Present')->count(),
            'late'    => $attendances->where('status', 'Late')->count(),
            'absent'  => $attendances->where('status', 'Absent')->count(),
            'leave'   => $attendances->where('status', 'Leave')->count(),
            'not_in'  => $employees->count() - $attendances->count(),
        ];

        // My attendance (for clock in/out widget)
        $myEmployee   = Employee::where('user_id', auth()->id())->first();
        $myAttendance = $myEmployee
            ? Attendance::where('employee_id', $myEmployee->id)->whereDate('date', today())->first()
            : null;

        return view('attendances.index', compact(
            'attendances', 'employees', 'departments',
            'stats', 'date', 'department', 'search', 'status',
            'myEmployee', 'myAttendance'
        ));
    }

    // Employee own attendance page
    public function myAttendance(Request $request)
    {
        $employee = Employee::where('user_id', auth()->id())->first();

        if (!$employee) {
            return view('attendances.my-attendance', ['employee' => null, 'today' => null, 'records' => collect()]);
        }

        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $today = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())->first();

        $records = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date', 'desc')
            ->get();

        $stats = [
            'present' => $records->where('status', 'Present')->count(),
            'late'    => $records->where('status', 'Late')->count(),
            'absent'  => $records->where('status', 'Absent')->count(),
            'leave'   => $records->where('status', 'Leave')->count(),
        ];

        return view('attendances.my-attendance', compact('employee', 'today', 'records', 'stats', 'month', 'year'));
    }

    // Clock In (with GPS validation)
    public function clockIn(Request $request)
    {
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $employee = Employee::where('user_id', auth()->id())->first();
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'No employee profile found!'], 422);
        }

        // Check already clocked in
        $existing = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())->first();
        if ($existing) {
            return response()->json(['success' => false, 'message' => 'You have already clocked in today!'], 422);
        }

        // GPS validation
        if (!Attendance::isWithinHospital($request->latitude, $request->longitude)) {
            $distance = round(Attendance::calculateDistance(
                $request->latitude, $request->longitude,
                config('app.hospital.latitude'), config('app.hospital.longitude')
            ));
            return response()->json([
                'success' => false,
                'message' => "Clock In Failed. You are not within the hospital premises. (Distance: {$distance}m away)"
            ], 422);
        }

        $clockInTime = now();
        $workStart   = \Carbon\Carbon::parse(today()->format('Y-m-d') . ' 08:30:00');
        $status      = $clockInTime->gt($workStart) ? 'Late' : 'Present';

        Attendance::create([
            'employee_id'        => $employee->id,
            'date'               => today(),
            'clock_in'           => $clockInTime->format('H:i:s'),
            'clock_in_latitude'  => $request->latitude,
            'clock_in_longitude' => $request->longitude,
            'status'             => $status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Clocked in at ' . $clockInTime->format('H:i') . '. Status: ' . $status,
            'status'  => $status,
            'time'    => $clockInTime->format('H:i'),
        ]);
    }

    // Clock Out (with GPS validation)
    public function clockOut(Request $request)
    {
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $employee = Employee::where('user_id', auth()->id())->first();
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'No employee profile found!'], 422);
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', today())->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'You have not clocked in today!'], 422);
        }

        if ($attendance->clock_out) {
            return response()->json(['success' => false, 'message' => 'You have already clocked out today!'], 422);
        }

        // GPS validation
        if (!Attendance::isWithinHospital($request->latitude, $request->longitude)) {
            $distance = round(Attendance::calculateDistance(
                $request->latitude, $request->longitude,
                config('app.hospital.latitude'), config('app.hospital.longitude')
            ));
            return response()->json([
                'success' => false,
                'message' => "Clock Out Failed. You are not within the hospital premises. (Distance: {$distance}m away)"
            ], 422);
        }

        $clockOutTime = now();
        $attendance->update([
            'clock_out'           => $clockOutTime->format('H:i:s'),
            'clock_out_latitude'  => $request->latitude,
            'clock_out_longitude' => $request->longitude,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Clocked out at ' . $clockOutTime->format('H:i') . '. Working hours: ' . $attendance->fresh()->getWorkingHours() . 'h',
            'time'    => $clockOutTime->format('H:i'),
            'hours'   => $attendance->fresh()->getWorkingHours(),
        ]);
    }

    // HR Manual attendance store
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date'        => 'required|date',
            'status'      => 'required|in:Present,Late,Absent,Leave',
            'clock_in'    => 'nullable',
            'clock_out'   => 'nullable',
            'notes'       => 'nullable|string',
        ]);

        Attendance::updateOrCreate(
            ['employee_id' => $request->employee_id, 'date' => $request->date],
            $request->only(['date', 'status', 'clock_in', 'clock_out', 'notes', 'employee_id'])
        );

        return back()->with('success', 'Attendance recorded!');
    }

    // HR Edit
    public function edit(Attendance $attendance)
    {
        $employees = Employee::with('user')->get();
        return view('attendances.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'status'    => 'required|in:Present,Late,Absent,Leave',
            'clock_in'  => 'nullable',
            'clock_out' => 'nullable',
            'notes'     => 'nullable|string',
        ]);

        $attendance->update($request->only(['status', 'clock_in', 'clock_out', 'notes']));
        return redirect()->route('attendances.index')->with('success', 'Attendance updated!');
    }

    // HR Delete
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return back()->with('success', 'Attendance record deleted.');
    }

    // Attendance History
    public function history(Request $request, Employee $employee)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $attendances = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->orderBy('date')
            ->get();

        $stats = [
            'present'     => $attendances->where('status', 'Present')->count(),
            'late'        => $attendances->where('status', 'Late')->count(),
            'absent'      => $attendances->where('status', 'Absent')->count(),
            'leave'       => $attendances->where('status', 'Leave')->count(),
            'total_hours' => $attendances->sum(fn($a) => $a->getWorkingHours()),
        ];

        return view('attendances.history', compact('employee', 'attendances', 'stats', 'month', 'year'));
    }
}