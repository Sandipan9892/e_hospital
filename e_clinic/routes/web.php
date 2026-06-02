<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DoctorAuthController;
use App\Http\Controllers\DiagnosticController;
use App\Http\Controllers\PatientAuthController;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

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
    
    // Cleaned up the 'overview' route
    Route::get('/admin/overview', [AdminAuthController::class, 'showOverview'])->name('admin.overview');

    // This is the core route for your 10-at-a-time decryption
    Route::get('/admin/doctors', [AdminAuthController::class, 'showDoctors'])->name('admin.doctors');
    
    Route::post('/admin/add-doctor', [AdminAuthController::class, 'addDoctor'])->name('admin.add-doctor');
    Route::delete('/admin/delete-doctor/{id}', [AdminAuthController::class, 'deleteDoctor'])->name('admin.delete-doctor');

    // Directing these to specific methods makes passing the $request (for pagination) easier
    Route::get('/admin/patient', [AdminAuthController::class, 'showPatients'])->name('admin.patient');
    Route::get('/admin/diagnostics', [AdminAuthController::class, 'showDiagnostics'])->name('admin.diagnostics');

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

    // Show the profile page
    Route::get('/doctor/profile', [DoctorAuthController::class, 'showProfile'])->name('doctor.profile');
    
    // Links the "Commit Location" button
    Route::post('/doctor/add-location', [DoctorAuthController::class, 'addLocation'])->name('doctor.add-location');
    
    // Links the "Trash" icon in the Vault
    Route::delete('/doctor/delete-location/{id}', [DoctorAuthController::class, 'deleteLocation'])->name('doctor.delete-location');

    // Links the "ACTIVE/BUSY" toggle
    Route::post('/doctor/update-status', [DoctorAuthController::class, 'updateStatus'])->name('doctor.update-status');
    
    // Links the "Activate GPS" satellite icon
    Route::post('/doctor/location/{id}/sync', [DoctorAuthController::class, 'syncLocationCoords'])->name('doctor.sync-location');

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

Route::middleware(['patient.auth'])->get('/patient/medical-vault', function () {
    $patient = Auth::guard('patient')->user();

    if (!$patient) {
        return redirect()->route('patient.login');
    }

    $prescriptions = \App\Models\Prescription::where('patient_id', $patient->id)
        ->latest()
        ->get();
    
    // Points strictly to your new reports page at views/patient/patientreport.blade.php
    return view('patient.patientreport', compact('patient', 'prescriptions'));
})->name('patient.reports.new');

// Logic Routes
Route::post('/patient/login', [PatientAuthController::class, 'login'])->name('patient.auth.submit');
Route::post('/patient/reset-password', [PatientAuthController::class, 'resetPassword'])->name('patient.reset.submit');
Route::post('/patient/logout', [PatientAuthController::class, 'logout'])->name('patient.logout');
Route::post('/patient-login-uplink', [PatientAuthController::class, 'handleLogin'])->name('patient.auth.submit2');
Route::post('/patient-logout', [PatientAuthController::class, 'handleLogout'])->name('patient.logout2');
Route::post('/patient/password-override', [PatientAuthController::class, 'handlePasswordOverride'])->name('patient.password.reset');

Route::post('/api/chat', function (Request $request) {
    try {
        // We use 'python' because that is your service name
        // We use '8000' because that is the port inside the container
        $response = Http::timeout(30)->post('http://python:8000/api/chat', [
            'query' => $request->input('query'),
            'url' => $request->input('url'),
            'doctor_name' => $request->input('doctor_name'),
        ]);

        return $response->json();
    } catch (\Exception $e) {
        return response()->json([
            'response' => 'Connection to Python service failed: ' . $e->getMessage()
        ], 500);
    }
});

Route::get('welcome', function () {
    return view('welcome');
});