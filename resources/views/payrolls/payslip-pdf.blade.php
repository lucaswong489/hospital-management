<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Payslip {{ $payroll->employee->employee_id }}</title>
<style>
    body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937; margin: 0; padding: 20px; }
    .header { text-align: center; border-bottom: 2px solid #0d9488; padding-bottom: 12px; margin-bottom: 12px; }
    .header h1 { font-size: 18px; color: #0d9488; margin: 0 0 4px; }
    .header p { margin: 0; color: #6b7280; font-size: 11px; }

    .period { text-align: center; margin-bottom: 14px; }
    .period span { background: #ccfbf1; color: #0f766e; padding: 5px 14px; border-radius: 12px; font-size: 12px; font-weight: bold; }

    .info-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; margin-bottom: 14px; }
    table.info { width: 100%; }
    table.info td { width: 50%; padding: 4px 0; font-size: 11px; }
    table.info .label { color: #9ca3af; font-size: 10px; text-transform: uppercase; }
    table.info .value { font-weight: bold; }

    .section-label { font-size: 10px; font-weight: bold; color: #6b7280; text-transform: uppercase; margin-bottom: 6px; }

    table.attendance { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
    table.attendance td { width: 25%; text-align: center; padding: 8px 4px; }
    table.attendance .present { background: #f0fdf4; color: #16a34a; }
    table.attendance .late { background: #fefce8; color: #ca8a04; }
    table.attendance .absent { background: #fef2f2; color: #dc2626; }
    table.attendance .leave { background: #eff6ff; color: #2563eb; }
    table.attendance .num { font-size: 16px; font-weight: bold; display: block; }
    table.attendance .lbl { font-size: 9px; color: #9ca3af; }

    table.salary { width: 100%; margin-bottom: 14px; }
    table.salary td { padding: 5px 0; border-bottom: 1px dashed #e5e7eb; font-size: 12px; }
    table.salary .num { text-align: right; font-weight: bold; }
    table.salary .overtime { color: #16a34a; }
    table.salary .deduction { color: #dc2626; }
    table.salary .net td { border-top: 2px solid #1f2937; border-bottom: none; padding-top: 8px; font-weight: bold; font-size: 14px; }
    table.salary .net .num { color: #0d9488; }

    .status { text-align: center; padding: 10px; border-radius: 6px; font-weight: bold; margin-bottom: 14px; font-size: 12px; }
    .status.paid { background: #dcfce7; color: #15803d; }
    .status.pending { background: #fef9c3; color: #a16207; }

    .footer { text-align: center; border-top: 1px solid #e5e7eb; padding-top: 10px; color: #9ca3af; font-size: 10px; }
</style>
</head>
<body>

    <div class="header">
        <h1>Hospital Management System</h1>
        <p>PAYSLIP</p>
    </div>

    <div class="period">
        <span>{{ \App\Models\Payroll::getMonthName($payroll->month) }} {{ $payroll->year }}</span>
    </div>

    <div class="info-box">
        <table class="info">
            <tr>
                <td>
                    <div class="label">Employee Name</div>
                    <div class="value">{{ $payroll->employee->user->name }}</div>
                </td>
                <td>
                    <div class="label">Employee ID</div>
                    <div class="value">{{ $payroll->employee->employee_id }}</div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="label">Department</div>
                    <div class="value">{{ $payroll->employee->department }}</div>
                </td>
                <td>
                    <div class="label">Position</div>
                    <div class="value">{{ $payroll->employee->position }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-label">Attendance Summary</div>
    <table class="attendance">
        <tr>
            <td class="present"><span class="num">{{ $attendanceStats['present'] }}</span><span class="lbl">Present</span></td>
            <td class="late"><span class="num">{{ $attendanceStats['late'] }}</span><span class="lbl">Late</span></td>
            <td class="absent"><span class="num">{{ $attendanceStats['absent'] }}</span><span class="lbl">Absent</span></td>
            <td class="leave"><span class="num">{{ $attendanceStats['leave'] }}</span><span class="lbl">Leave</span></td>
        </tr>
    </table>

    <div class="section-label">Salary Breakdown</div>
    <table class="salary">
        <tr>
            <td>Basic Salary</td>
            <td class="num">RM {{ number_format($payroll->basic_salary, 2) }}</td>
        </tr>
        <tr class="overtime">
            <td>Overtime Pay</td>
            <td class="num">+ RM {{ number_format($payroll->overtime_pay, 2) }}</td>
        </tr>
        <tr class="deduction">
            <td>Deductions</td>
            <td class="num">- RM {{ number_format($payroll->deductions, 2) }}</td>
        </tr>
        <tr class="net">
            <td>NET SALARY</td>
            <td class="num">RM {{ number_format($payroll->net_salary, 2) }}</td>
        </tr>
    </table>

    <div class="status {{ $payroll->status === 'Paid' ? 'paid' : 'pending' }}">
        {{ $payroll->status === 'Paid' ? 'PAID' : 'PENDING PAYMENT' }}
    </div>

    <div class="footer">
        <p>This is a computer-generated payslip.</p>
        <p>Hospital Management System &middot; {{ now()->format('d M Y, H:i') }}</p>
    </div>

</body>
</html>
