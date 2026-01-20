<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;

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

// Route for step 2a
Route::post('/admin/verify-otp', [AdminAuthController::class, 'verifyOtp']);

// Route for step 2b
Route::post('/admin/verify-otp', [AdminAuthController::class, 'verifyOtp']);

Route::get('/admin/dashboard', function () {
    if (!session()->has('admin_logged_in')) {
        return redirect('/admin/login');
    }
    // Fetch the admin name from the database using the session ID
    $admin = \App\Models\Admin::find(session('admin_logged_in'));
    return view('admin.admindashboard', [
        'adminName' => $admin->name ?? 'Administrator'
    ]);
})->name('admin.dashboard');