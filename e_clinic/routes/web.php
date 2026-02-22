<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DoctorAuthController;
use App\Http\Controllers\DiagnosticController;
use App\Http\Controllers\PatientAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('maindashboard');
});

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('about.us');

Route::get('/contacts', function () {
    return view('contacts');
})->name('contacts');

Route::get('/exploreplatform', function () {
    return view('exploreplatform');
})->name('explore.platform');

Route::get('/explorepatientview', function () {
    return view('explorepatientview');
})->name('explore.patient.view');

Route::get('/exploredoctorworkflow', function () {
    return view('exploredoctorworkflow');
})->name('explore.doctor.workflow');

Route::get('/exploreadmincontrols', function () {
    return view('exploreadmincontrols');
})->name('explore.admin.controls');

Route::get('/research', function () {
    return view('research');
})->name('research');

Route::get('/adminlogin', function () {
    return view('adminlogin');
})->name('admin.login');

// Route for step 1
Route::post('/admin/login-step-1', [AdminAuthController::class, 'login']);

// Route for step 2
Route::post('/admin/verify-otp', [AdminAuthController::class, 'verifyOtp']);


Route::middleware(['admin.auth'])->group(function () {
    
    Route::get('/admin/dashboard', [AdminAuthController::class, 'showPage'])->name('admin.dashboard');
    Route::get('/admin/overview', function() {
        return App::make(AdminAuthController::class)->showPage('adminoverview');
    })->name('admin.overview');

    Route::get('/admin/doctors', [AdminAuthController::class, 'showDoctors'])->name('admin.doctors');
    Route::post('/admin/add-doctor', [AdminAuthController::class, 'addDoctor'])->name('admin.add-doctor');
    Route::delete('/admin/delete-doctor/{id}', [AdminAuthController::class, 'deleteDoctor'])->name('admin.delete-doctor');

    Route::get('/admin/patient', function() {
        return App::make(AdminAuthController::class)->showPage('adminpatient');
    })->name('admin.patient');
    
    Route::get('/admin/diagnostics', function() {
        return App::make(AdminAuthController::class)->showPage('admindiagnostics');
    })->name('admin.diagnostics');

    Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

Route::get('/doctor/login', function () {
    return view('doctorlogin');
})->name('doctor.login');

// Route for doctor login
Route::post('/doctor/login-step-1', [DoctorAuthController::class, 'login'])->name('doctor.login.submit');

// Route for doctor otp
Route::post('/doctor/verify-otp', [DoctorAuthController::class, 'verifyOtp'])->name('doctor.verify.otp');

Route::middleware(['doctor.auth'])->group(function () {
    
    // --- The Primary Neural Workspace (Single Page) ---
    Route::get('/doctor/dashboard', [DoctorAuthController::class, 'showDashboard'])->name('doctor.dashboard');

    // --- Sidebar & Profile Actions ---
    Route::post('/doctor/save-notes', [DoctorAuthController::class, 'saveNotes'])->name('doctor.save-notes');
    Route::delete('/doctor/delete-note/{id}', [DoctorAuthController::class, 'deleteNote'])->name('doctor.delete-note');

    // Updated route: Now integrated cleanly into the group
    Route::post('/doctor/update-location', [DoctorAuthController::class, 'updateLocation'])->name('doctor.update-location');

    // --- Patient Onboarding (New Patient Section) ---
    Route::post('/doctor/store-patient', [DoctorAuthController::class, 'storePatient'])->name('doctor.store-patient');

    // --- Access & Decryption (Find Patient Section) ---
    Route::post('/doctor/access-patient', [DoctorAuthController::class, 'accessPatient'])->name('doctor.access-patient');

    // --- AI Engine Bridge (Prediction Panel Section) ---
    Route::post('/doctor/get-prediction', [DoctorAuthController::class, 'getAIPrediction'])->name('doctor.get-prediction');
    Route::post('/doctor/feedback', [DoctorAuthController::class, 'submitFeedback'])->name('doctor.feedback');

    // --- Clinical Records (Prescription Section) ---
    Route::post('/doctor/commit-prescription', [DoctorAuthController::class, 'commitPrescription'])->name('doctor.commit-prescription');
    Route::post('/doctor/archive-report', [DoctorAuthController::class, 'archiveReport'])->name('doctor.archive-report');
    
    // --- Session Termination ---
    Route::get('/doctor/logout', [DoctorAuthController::class, 'logout'])->name('doctor.logout');
});

// Move this OUTSIDE of Route::middleware(['auth'])...
Route::post('/diagnose-scan', [App\Http\Controllers\DiagnosticController::class, 'processSymptomScan']);

Route::get('/patient/dashboard', function () {
    return view('patient.patientdashboard');
})->name('patient.dashboard');

// View Routes
Route::get('/patient/login', function () { return view('patientlogin'); })->name('patient.login');

// Protected Route (Requires Login)
Route::middleware(['patient.auth'])->get('/patient/vault', function () {
    $patient = Auth::guard('patient')->user();

    // Fail-safe redirect if session expired between middleware and route
    if (!$patient) {
        return redirect()->route('patient.login');
    }

    $prescriptions = \App\Models\Prescription::where('patient_id', $patient->id)
        ->latest()
        ->get();
    
    return view('patientvault', compact('patient', 'prescriptions'));
})->name('patient.vault');

// Logic Routes
Route::post('/patient/login', [PatientAuthController::class, 'login'])->name('patient.auth.submit');
Route::post('/patient/reset-password', [PatientAuthController::class, 'resetPassword'])->name('patient.reset.submit');
Route::post('/patient/logout', [PatientAuthController::class, 'logout'])->name('patient.logout');

Route::get('welcome', function () {
    return view('welcome');
});