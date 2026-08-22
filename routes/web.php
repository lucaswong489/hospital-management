<?php
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\VitalController;
use App\Http\Controllers\LabTestController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\PatientDocumentController;
use App\Http\Controllers\NotificationController;

Route::get('api/patients/search', [PatientController::class, 'search'])
    ->name('api.patients.search')
    ->middleware(['auth', 'permission:view patients']);
Route::get('api/billing/patient-prescriptions', [BillingController::class, 'getPatientPrescriptions'])
    ->name('api.billing.patient-prescriptions')
    ->middleware(['auth', 'permission:create bills']);

Route::get('/', function () {
    return redirect()->route('login');
});

// All authenticated routes
Route::middleware(['auth'])->group(function () {

    // Admin
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard')
        ->middleware('role:Admin');

    // Doctor
    Route::get('/doctor/dashboard', [DashboardController::class, 'doctor'])
        ->name('doctor.dashboard')
        ->middleware('role:Doctor');

    // Nurse
    Route::get('/nurse/dashboard', [DashboardController::class, 'nurse'])
        ->name('nurse.dashboard')
        ->middleware('role:Nurse');

    // Pharmacist
    Route::get('/pharmacist/dashboard', [DashboardController::class, 'pharmacist'])
        ->name('pharmacist.dashboard')
        ->middleware('role:Pharmacist');

    // HR Staff
    Route::get('/hr/dashboard', [DashboardController::class, 'hr'])
        ->name('hr.dashboard')
        ->middleware('role:HR Staff');

    // Receptionist
    Route::get('/receptionist/dashboard', [DashboardController::class, 'receptionist'])
        ->name('receptionist.dashboard')
        ->middleware('role:Receptionist');

        // Patient Routes
    Route::resource('patients', PatientController::class)
        ->middlewareFor(['index', 'show'], 'permission:view patients')
        ->middlewareFor(['create', 'store'], 'permission:create patients')
        ->middlewareFor(['edit', 'update'], 'permission:edit patients')
        ->middlewareFor('destroy', 'permission:delete patients');

    Route::post('patients/{patient}/documents', [PatientDocumentController::class, 'store'])->name('patient-documents.store')
        ->middleware('permission:edit patients');
    Route::get('patient-documents/{patientDocument}/download', [PatientDocumentController::class, 'download'])->name('patient-documents.download')
        ->middleware('permission:view patients');
    Route::delete('patient-documents/{patientDocument}', [PatientDocumentController::class, 'destroy'])->name('patient-documents.destroy')
        ->middleware('permission:delete patients');

    Route::resource('appointments', AppointmentController::class)
        ->middlewareFor(['index', 'show'], 'permission:view appointments')
        ->middlewareFor(['create', 'store'], 'permission:create appointments')
        ->middlewareFor(['edit', 'update'], 'permission:edit appointments')
        ->middlewareFor('destroy', 'permission:delete appointments');

    Route::resource('medical-records', MedicalRecordController::class)
        ->middlewareFor(['index', 'show'], 'permission:view medical_records')
        ->middlewareFor(['create', 'store'], 'permission:create medical_records')
        ->middlewareFor(['edit', 'update'], 'permission:edit medical_records')
        ->middlewareFor('destroy', 'permission:delete medical_records');
    Route::get('patients/{patientId}/history', [MedicalRecordController::class, 'patientHistory'])
        ->name('medical-records.history')
        ->middleware('permission:view medical_records');

    Route::resource('medicines', MedicineController::class)
        ->middlewareFor(['index', 'show'], 'permission:view inventory')
        ->middlewareFor(['create', 'store'], 'permission:create inventory')
        ->middlewareFor(['edit', 'update'], 'permission:edit inventory')
        ->middlewareFor('destroy', 'permission:delete inventory');
    Route::post('medicines/{medicine}/stock-in', [MedicineController::class, 'stockIn'])->name('medicines.stock-in')
        ->middleware('permission:edit inventory');
    Route::post('medicines/{medicine}/stock-out', [MedicineController::class, 'stockOut'])->name('medicines.stock-out')
        ->middleware('permission:edit inventory');

    Route::resource('suppliers', SupplierController::class)
        ->middlewareFor(['index', 'show'], 'permission:view inventory')
        ->middlewareFor(['create', 'store'], 'permission:create inventory')
        ->middlewareFor(['edit', 'update'], 'permission:edit inventory')
        ->middlewareFor('destroy', 'permission:delete inventory');

    // Prescription Routes — index/show/create/store share the same access as the nav "Prescriptions" link
    Route::get('prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index')
        ->middleware('permission:view medical_records|create medical_records|view inventory');
    Route::get('prescriptions/create', [PrescriptionController::class, 'create'])->name('prescriptions.create')
        ->middleware('permission:create medical_records');
    Route::post('prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store')
        ->middleware('permission:create medical_records');
    Route::get('prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show')
        ->middleware('permission:view medical_records|create medical_records|view inventory');
    Route::delete('prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy')
        ->middleware('permission:create medical_records');
    Route::post('prescriptions/{prescription}/dispense', [PrescriptionController::class, 'dispense'])->name('prescriptions.dispense')
        ->middleware('permission:edit inventory');

    // Vitals — no dedicated permission exists; reuse the clinical medical_records permissions
    Route::get('vitals/create', [VitalController::class, 'create'])->name('vitals.create')
        ->middleware('permission:create medical_records');
    Route::post('vitals', [VitalController::class, 'store'])->name('vitals.store')
        ->middleware('permission:create medical_records');
    Route::get('vitals/{appointmentId}', [VitalController::class, 'show'])->name('vitals.show')
        ->middleware('permission:view medical_records');
    Route::get('vitals/patient/create', [VitalController::class, 'createByPatient'])->name('vitals.create-by-patient')
        ->middleware('permission:create medical_records');
Route::post('vitals/patient/store', [VitalController::class, 'storeByPatient'])->name('vitals.store-by-patient')
        ->middleware('permission:create medical_records');

    // Lab Test Routes
// edit/update are excluded: LabTestController never implemented them (fill-results
// is the existing, intended workflow for entering/correcting results), so those
// resource actions were dead routes that 500'd if ever visited directly.
Route::resource('lab-tests', LabTestController::class)
    ->except(['edit', 'update'])
    ->middlewareFor(['index', 'show'], 'permission:view medical_records|create medical_records')
    ->middlewareFor(['create', 'store'], 'permission:create medical_records')
    ->middlewareFor('destroy', 'permission:delete medical_records');
Route::post('lab-tests/{labTest}/fill-results', [LabTestController::class, 'fillResults'])->name('lab-tests.fill-results')
    ->middleware('permission:create medical_records');
Route::get('api/lab-test-names', [LabTestController::class, 'getTestNames'])->name('api.lab-test-names')
    ->middleware('permission:view medical_records|create medical_records');
Route::get('api/lab-test-parameters', [LabTestController::class, 'getParameters'])->name('api.lab-test-parameters')
    ->middleware('permission:view medical_records|create medical_records');

// Medicine search is used by both Inventory and Prescription creation (Doctor/Nurse), so it must
// accept the broader prescription access set, not 'view inventory' alone.
Route::get('api/medicines/search', [MedicineController::class, 'search'])->name('api.medicines.search')
    ->middleware('permission:view medical_records|create medical_records|view inventory');

// Queue Routes — same access as the nav "Queue" link
Route::middleware('permission:view patients|create patients')->group(function () {
    Route::get('queues', [QueueController::class, 'index'])->name('queues.index');
    Route::post('queues/checkin', [QueueController::class, 'checkin'])->name('queues.checkin');
    Route::post('queues/call-next', [QueueController::class, 'callNext'])->name('queues.call-next');
    Route::post('queues/{queue}/call', [QueueController::class, 'call'])->name('queues.call');
    Route::post('queues/{queue}/start-consult', [QueueController::class, 'startConsult'])->name('queues.start-consult');
    Route::post('queues/{queue}/complete', [QueueController::class, 'complete'])->name('queues.complete');
    Route::post('queues/{queue}/skip', [QueueController::class, 'skip'])->name('queues.skip');
});

    // Notifications — self-service, ownership-scoped (no permission needed, same
    // pattern as attendances.my): any authenticated user manages only their own.
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

// Billing, HR, Attendance, Payroll, Shifts Routes
Route::middleware(['auth'])->group(function () {
    // Billing Routes
    Route::get('billing', [BillingController::class, 'index'])->name('billing.index')
        ->middleware('permission:view bills');
    Route::get('billing/create', [BillingController::class, 'create'])->name('billing.create')
        ->middleware('permission:create bills');
    Route::post('billing', [BillingController::class, 'store'])->name('billing.store')
        ->middleware('permission:create bills');
    Route::get('billing/{billing}', [BillingController::class, 'show'])->name('billing.show')
        ->middleware('permission:view bills');
    Route::post('billing/{billing}/payment', [BillingController::class, 'processPayment'])->name('billing.payment')
        ->middleware('permission:create bills');
    Route::post('billing/{billing}/cancel', [BillingController::class, 'cancel'])->name('billing.cancel')
        ->middleware('permission:create bills');
    Route::get('billing/{billing}/receipt', [BillingController::class, 'receipt'])->name('billing.receipt')
        ->middleware('permission:view bills');
    Route::get('billing/{billing}/receipt/pdf', [BillingController::class, 'downloadReceipt'])->name('billing.receipt.pdf')
        ->middleware('permission:view bills');
    Route::get('api/billing/patient-data', [BillingController::class, 'getPatientData'])->name('api.billing.patient-data')
        ->middleware('permission:view bills');

    // HR Management Routes
    Route::resource('employees', EmployeeController::class)
        ->middlewareFor(['index', 'show'], 'permission:view employees')
        ->middlewareFor(['create', 'store'], 'permission:create employees')
        ->middlewareFor(['edit', 'update'], 'permission:edit employees')
        ->middlewareFor('destroy', 'permission:delete employees');
    Route::get('employees/{employee}/attendance-history', [AttendanceController::class, 'history'])->name('attendances.history')
        ->middleware('permission:view attendance|manage attendance');

    // Attendance Routes
    Route::get('attendances', [AttendanceController::class, 'index'])->name('attendances.index')
        ->middleware('permission:view attendance|manage attendance');
    // Self-service: any authenticated employee clocks in/out for themselves — no HR permission required
    Route::get('attendances/my', [AttendanceController::class, 'myAttendance'])->name('attendances.my');
    Route::post('attendances/clock-in', [AttendanceController::class, 'clockIn'])->name('attendances.clock-in');
    Route::post('attendances/clock-out', [AttendanceController::class, 'clockOut'])->name('attendances.clock-out');
    Route::post('attendances', [AttendanceController::class, 'store'])->name('attendances.store')
        ->middleware('permission:manage attendance');
    Route::get('attendances/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit')
        ->middleware('permission:manage attendance');
    Route::put('attendances/{attendance}', [AttendanceController::class, 'update'])->name('attendances.update')
        ->middleware('permission:manage attendance');
    Route::delete('attendances/{attendance}', [AttendanceController::class, 'destroy'])->name('attendances.destroy')
        ->middleware('permission:manage attendance');

    // Payroll
    Route::get('payrolls', [PayrollController::class, 'index'])->name('payrolls.index')
        ->middleware('permission:view payroll|manage payroll');
    Route::post('payrolls/generate', [PayrollController::class, 'generate'])->name('payrolls.generate')
        ->middleware('permission:manage payroll');
    Route::post('payrolls/{payroll}/mark-paid', [PayrollController::class, 'markPaid'])->name('payrolls.mark-paid')
        ->middleware('permission:manage payroll');
    Route::get('payrolls/{payroll}/payslip', [PayrollController::class, 'payslip'])->name('payrolls.payslip')
        ->middleware('permission:view payroll|manage payroll');
    Route::get('payrolls/{payroll}/payslip/pdf', [PayrollController::class, 'downloadPayslip'])->name('payrolls.payslip.pdf')
        ->middleware('permission:view payroll|manage payroll');

    // Shifts
    Route::get('shifts', [ShiftController::class, 'index'])->name('shifts.index')
        ->middleware('permission:view attendance|manage attendance');
    Route::post('shifts', [ShiftController::class, 'store'])->name('shifts.store')
        ->middleware('permission:manage attendance');
});

// Analytics / Management Report Dashboard
Route::get('analytics', [AnalyticsController::class, 'index'])
    ->name('analytics.index')
    ->middleware(['auth', 'permission:view reports']);
Route::get('analytics/export/pdf', [AnalyticsController::class, 'exportPdf'])
    ->name('analytics.export.pdf')
    ->middleware(['auth', 'permission:view reports']);
Route::get('analytics/export/excel', [AnalyticsController::class, 'exportExcel'])
    ->name('analytics.export.excel')
    ->middleware(['auth', 'permission:view reports']);

// User Management (Admin only)
Route::resource('users', UserController::class)->middleware('role:Admin');

// Queue Display Board (Public)
Route::get('queue-display', [QueueController::class, 'display'])->name('queues.display');

require __DIR__.'/auth.php';