<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->get('search');
        $department = $request->get('department');
        $status     = $request->get('status');

        $employees = Employee::with('user')
            ->when($search, fn($q) => $q->where('employee_id', 'like', "%$search%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$search%")))
            ->when($department, fn($q) => $q->where('department', $department))
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()->paginate(10);

        $departments = Employee::distinct()->pluck('department')->filter();

        $stats = [
            'total'    => Employee::count(),
            'active'   => Employee::where('status', 'Active')->count(),
            'inactive' => Employee::where('status', 'Inactive')->count(),
        ];

        return view('employees.index', compact('employees', 'departments', 'stats', 'search', 'department', 'status'));
    }

    public function create()
    {
        // Only users without employee profile
        $users = User::whereDoesntHave('employee')->get();
        $departments = ['Medical', 'Nursing', 'Pharmacy', 'HR', 'Reception', 'Administration', 'IT', 'Maintenance'];
        return view('employees.create', compact('users', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'      => 'required|exists:users,id|unique:employees,user_id',
            'department'   => 'required|string',
            'position'     => 'required|string',
            'phone'        => 'required|string',
            'join_date'    => 'required|date',
            'basic_salary' => 'required|numeric|min:0',
        ]);

        // Auto generate Employee ID
        $count = Employee::withTrashed()->count() + 1;
        $empId = 'EMP' . str_pad($count, 4, '0', STR_PAD_LEFT);

        Employee::create(array_merge($request->all(), [
            'employee_id' => $empId,
            'status'      => 'Active',
        ]));

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully!');
    }

    public function show(Employee $employee)
    {
        $employee->load(['user', 'shifts', 'attendances', 'payrolls']);

        // Attendance stats this month
        $monthAttendance = $employee->attendances()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->get();

        $attendanceStats = [
            'present' => $monthAttendance->where('status', 'Present')->count(),
            'late'    => $monthAttendance->where('status', 'Late')->count(),
            'absent'  => $monthAttendance->where('status', 'Absent')->count(),
            'leave'   => $monthAttendance->where('status', 'Leave')->count(),
        ];

        return view('employees.show', compact('employee', 'attendanceStats'));
    }

    public function edit(Employee $employee)
    {
        $departments = ['Medical', 'Nursing', 'Pharmacy', 'HR', 'Reception', 'Administration', 'IT', 'Maintenance'];
        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'department'   => 'required|string',
            'position'     => 'required|string',
            'phone'        => 'required|string',
            'join_date'    => 'required|date',
            'basic_salary' => 'required|numeric|min:0',
            'status'       => 'required|in:Active,Inactive',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully!');
    }
}