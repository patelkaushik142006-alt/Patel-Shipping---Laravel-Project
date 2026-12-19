
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;

// Login Routes
Route::middleware('guest')->group(function () {

    

    Route::get('/', function () {
        return redirect('/login');
    });

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'loginPost'])
        ->name('login.post');

});
// Forgot Password Routes
Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');

// Reset Password Routes
Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordPage'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'updatePassword'])
    ->name('password.update');

// Login Required
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

    // Shipments
    // Add this inside your existing auth middleware group in routes/web.php.
    Route::resource('shipments', ShipmentController::class);

    // Customers
   Route::middleware(['auth'])->group(function () {

    Route::resource('customers', CustomerController::class);

    Route::get(
        '/customers/{customer}/history',
        [CustomerController::class, 'history']
    )->name('customers.history');

});

    // Tracking
    Route::get('/tracking', [TrackingController::class, 'index'])
    ->name('tracking.index');

    Route::post('/tracking/{shipment}/updates', [TrackingController::class, 'store'])
    ->name('tracking.updates.store');
   
    // Reports

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // Export Excel / CSV

    Route::get('/reports/export-excel', [ReportController::class, 'exportExcel'])
        ->name('reports.excel');


    // Settings
    Route::middleware(['auth'])->group(function () {

    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    Route::post('/settings/update', [SettingController::class, 'update'])
        ->name('settings.update');

    Route::post('/settings/password', [SettingController::class, 'updatePassword'])
        ->name('settings.password');});
    // Add Employee
    Route::get('/employees/create', [EmployeeController::class, 'create'])
        ->name('employees.create');

    Route::post('/employees/store', [EmployeeController::class, 'store'])
        ->name('employees.store');

    // Logout
    Route::get('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
