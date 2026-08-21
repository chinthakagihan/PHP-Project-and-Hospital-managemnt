<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ReceptionController;

Route::get('/', function () {
    return view('welcome');
});
Route::post('/welcome', [AuthController::class, 'login'])
->name('login.authenticate');

//dashboard routes
Route::get('/admin/dashboard', function () {
    return view('layouts.admin_dash');})->middleware('auth') 
    ->name('admin.dashboard');

Route::get('/reception/dashboard', function () {
    return view('reception.dashboard');
})->middleware('auth')
->name('reception.dashboard');

Route::get('/doctor/dashboard', function () {
    return view('layouts.doctor_dash');})->middleware('auth')
    ->name('doctor.dashboard');

Route::get('/welcome', function () {
    return view('welcome');})->middleware('auth')
    ->name('welcome');

    // petioned edit
Route::middleware(['auth'])->group(function () {
    
    // 1. Reception Dashboard View (dashboard.blade.php)
    Route::get('/reception/dashboard', [PatientController::class, 'dashboard'])->name('reception.dashboard');

    // 2. Patient Management List View (patients.blade.php)
    Route::get('/reception/patients', [PatientController::class, 'index'])->name('reception.patients');

    // 3. Patient Registration Views (register.blade.php)
    Route::get('/reception/patient/create', [PatientController::class, 'create'])->name('reception.create_patient');
    Route::post('/reception/patient/store', [PatientController::class, 'store'])->name('reception.patient.store');

    // 4. Patient Edit/Update Views (edit_patient.blade.php)
    Route::get('/reception/patient/{id}/edit', [PatientController::class, 'edit'])->name('reception.edit_patient');
    Route::put('/reception/patient/{id}/update', [PatientController::class, 'update'])->name('reception.update_patient');

    // 5. Delete Action
    Route::delete('/reception/patient/{id}', [PatientController::class, 'destroy'])->name('reception.delete_patient');

    // Add this line inside your auth group to receive the selected dropdown options
    Route::post('/reception/patient/{id}/update-status', [PatientController::class, 'updateStatus'])->name('reception.update_status');

    Route::post('/login', [AuthController::class, 'login'])
->name('login.authenticate');
});
