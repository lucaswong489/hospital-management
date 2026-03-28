<?php
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AppointmentController;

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
    Route::resource('patients', PatientController::class);
    Route::resource('appointments', AppointmentController::class);
});

require __DIR__.'/auth.php';