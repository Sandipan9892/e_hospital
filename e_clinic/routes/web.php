<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DoctorAuthController;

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
    
    Route::get('/doctor/dashboard', [DoctorAuthController::class, 'showDashboard'])->name('doctor.dashboard');
    
    Route::get('/doctor/logout', [DoctorAuthController::class, 'logout'])->name('doctor.logout');
});

Route::get('/patient/dashboard', function () {
    return view('patientdashboard');
})->name('patient.dashboard');