<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GateController;
use App\Http\Controllers\ComponentController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OtpController;


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Data Gate
|--------------------------------------------------------------------------
*/

// Gate - semua role boleh melihat
Route::get('/gates', [GateController::class, 'index'])
    ->middleware(['auth', 'role:admin,teknisi,supervisor'])
    ->name('gates.index');

Route::get('/gates/{gate}', [GateController::class, 'show'])
    ->middleware(['auth', 'role:admin,teknisi,supervisor'])
    ->name('gates.show');


// Gate - hanya Admin
Route::get('/gates/create', [GateController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('gates.create');

Route::post('/gates', [GateController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('gates.store');

Route::get('/gates/{gate}/edit', [GateController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('gates.edit');

Route::put('/gates/{gate}', [GateController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('gates.update');

Route::patch('/gates/{gate}', [GateController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('gates.update');

Route::delete('/gates/{gate}', [GateController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('gates.destroy');


/*
|--------------------------------------------------------------------------
| Data Komponen
|--------------------------------------------------------------------------
*/

// Semua role boleh melihat
Route::get('/components', [ComponentController::class, 'index'])
    ->middleware(['auth', 'role:admin,teknisi,supervisor'])
    ->name('components.index');

Route::get('/components/{component}', [ComponentController::class, 'show'])
    ->middleware(['auth', 'role:admin,teknisi,supervisor'])
    ->name('components.show');


// Hanya Admin yang boleh mengelola
Route::get('/components/create', [ComponentController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('components.create');

Route::post('/components', [ComponentController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('components.store');

Route::get('/components/{component}/edit', [ComponentController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('components.edit');

Route::put('/components/{component}', [ComponentController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('components.update');

Route::patch('/components/{component}', [ComponentController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('components.update.patch');

Route::delete('/components/{component}', [ComponentController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('components.destroy');

/*
|--------------------------------------------------------------------------
| Data Teknisi
|--------------------------------------------------------------------------
*/

Route::resource('technicians', TechnicianController::class)
    ->middleware('auth');
/*
|--------------------------------------------------------------------------
| Data Teknisi
|--------------------------------------------------------------------------
*/

// Semua role boleh melihat
Route::get('/technicians', [TechnicianController::class, 'index'])
    ->middleware(['auth', 'role:admin,teknisi,supervisor'])
    ->name('technicians.index');

Route::get('/technicians/{technician}', [TechnicianController::class, 'show'])
    ->middleware(['auth', 'role:admin,teknisi,supervisor'])
    ->name('technicians.show');


// Hanya Admin yang boleh mengelola
Route::get('/technicians/create', [TechnicianController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('technicians.create');

Route::post('/technicians', [TechnicianController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('technicians.store');

Route::get('/technicians/{technician}/edit', [TechnicianController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('technicians.edit');

Route::put('/technicians/{technician}', [TechnicianController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('technicians.update');

Route::patch('/technicians/{technician}', [TechnicianController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('technicians.update.patch');

Route::delete('/technicians/{technician}', [TechnicianController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('technicians.destroy');

/*
|--------------------------------------------------------------------------
| Data Maintenance
|--------------------------------------------------------------------------
*/

Route::resource('maintenances', MaintenanceController::class)
    ->middleware(['auth', 'role:admin,teknisi']);


/*
|--------------------------------------------------------------------------
| Laporan Maintenance
|--------------------------------------------------------------------------
*/

Route::get('/reports/maintenance', [ReportController::class, 'maintenance'])
    ->middleware(['auth', 'role:admin,supervisor'])
    ->name('reports.maintenance');


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
|--------------------------------------------------------------------------
| Data Akun
|--------------------------------------------------------------------------
*/

// Hanya Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');
});


/*
|--------------------------------------------------------------------------
| Verifikasi OTP
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/verify-otp', [OtpController::class, 'show'])
        ->name('otp.verify');

    Route::post('/verify-otp', [OtpController::class, 'verify'])
        ->name('otp.verify.process');

});

});
/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';