<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Welcome route
Route::get('/', function () {
    return view('welcome');
});

Route::get('/maintenance', function () {
    return view('maintenance-page');
})->name('maintenance');

Route::get('/help-and-support', function () {
    return view('help-and-support');
})->name('help-and-support');



// ERP Routes with additional permissions
Route::prefix('admin')->middleware(['auth', 'permission.add'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role & User resource controllers
    Route::resource('role', RoleController::class);
    Route::resource('user', UserController::class);

    //Department Controller
    Route::prefix('department')->name('department.')->group(function () {
        Route::get('trash', [DepartmentController::class, 'trash'])->name('trash');
        Route::get('restore/{id}', [DepartmentController::class, 'restore'])->name('restore');
        Route::get('permanentDelete/{id}', [DepartmentController::class, 'permanentDelete'])->name('permanentDelete');
    });
    // Department resource controllers
    Route::resource('department', DepartmentController::class);
});


require __DIR__ . '/auth.php';
