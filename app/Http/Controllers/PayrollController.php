<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $payrolls = Payroll::with('employee.user')
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        $employees = Employee::with('user')->where('status', 'Active')->get();

        // Check which employees don't have payroll yet
        $employeesWithPayroll = $payrolls->pluck('employee_id')->toArray();
        $employeesWithout = $employees->filter(fn($e) => !in_array($e->id, $employeesWithPayroll));

        return view('payrolls.index', compact(
            'payrolls', 'employees', 'employeesWithout', 'month', 'year'
        ));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month'       => 'required|integer|min:1|max:12',
            'year'        => 'required|integer',
            'overtime_pay'=> 'nullable|numeric|min:0',
            'deductions'  => 'nullable|numeric|min:0',
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        // Check if already exists
        $existing = Payroll::where('employee_id', $employee->id)
            ->where('month', $request->month)
            ->where('year', $request->year)
            ->first();

        if ($existing) {
            return back()->with('error', 'Payroll already generated for this employee this month!');
        }

        // Calculate attendance-based deductions
        $absences = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', $request->month)
            ->whereYear('date', $request->year)
            ->where('status', 'Absent')
            ->count();

        $dailyRate    = $employee->basic_salary / 26;
        $absentDeduct = $absences * $dailyRate;

        $overtimePay = $request->overtime_pay ?? 0;
        $deductions  = ($request->deductions ?? 0) + $absentDeduct;
        $netSalary   = $employee->basic_salary + $overtimePay - $deductions;

        Payroll::create([
            'employee_id'  => $employee->id,
            'month'        => $request->month,
            'year'         => $request->year,
            'basic_salary' => $employee->basic_salary,
            'overtime_pay' => $overtimePay,
            'deductions'   => $deductions,
            'net_salary'   => max(0, $netSalary),
            'status'       => 'Pending',
        ]);

        return back()->with('success', 'Payroll generated for ' . $employee->user->name . '!');
    }

    public function markPaid(Payroll $payroll)
    {
        $payroll->update(['status' => 'Paid']);
        return back()->with('success', 'Payroll marked as paid!');
    }

    public function payslip(Payroll $payroll)
    {
        $payroll->load('employee.user');
        $attendanceStats = $this->attendanceStatsFor($payroll);

        return view('payrolls.payslip', compact('payroll', 'attendanceStats'));
    }

    public function downloadPayslip(Payroll $payroll)
    {
        $payroll->load('employee.user');
        $attendanceStats = $this->attendanceStatsFor($payroll);

        $pdf = Pdf::loadView('payrolls.payslip-pdf', compact('payroll', 'attendanceStats'))->setPaper('a5', 'portrait');

        $filename = 'Payslip_' . $payroll->employee->employee_id . '_' . $payroll->month . '_' . $payroll->year . '.pdf';

        return $pdf->download($filename);
    }

    private function attendanceStatsFor(Payroll $payroll): array
    {
        $attendances = Attendance::where('employee_id', $payroll->employee_id)
            ->whereMonth('date', $payroll->month)
            ->whereYear('date', $payroll->year)
            ->get();

        return [
            'present' => $attendances->where('status', 'Present')->count(),
            'late'    => $attendances->where('status', 'Late')->count(),
            'absent'  => $attendances->where('status', 'Absent')->count(),
            'leave'   => $attendances->where('status', 'Leave')->count(),
        ];
    }
}