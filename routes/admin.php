<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;

// Prefix និង name middleware នឹងកំណត់នៅ bootstrap/app.php វិញ
// ដូច្នេះនៅទីនេះមិនចាំបាច់ Route::prefix() ទៀតទេ
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);

// Routes ដែលត្រូវការ login ជា admin សិន (protected)
Route::middleware('auth:admin')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // នេះជាកន្លែងដែលបន្ថែម Categories/Products/Orders admin CRUD នាពេលក្រោយ
    Route::get('dashboard', function () {
        return view('Admin.dashboardPartial'); // placeholder view
    })->name('dashboard');
});