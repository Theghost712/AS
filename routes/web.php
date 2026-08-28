<?php

use App\Http\Controllers\GeminiController;
use App\Http\Controllers\AssetManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('overview'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('overview'))->name('dashboard');
    Route::get('/overview', [DashboardController::class, 'overview'])->name('overview');
    Route::get('/register-asset', [DashboardController::class, 'registerAsset'])->middleware('role:admin,manager,storekeeper')->name('register-asset');
    Route::get('/current-stock', [DashboardController::class, 'currentStock'])->name('current-stock');
    Route::get('/movement-history', [DashboardController::class, 'movementHistory'])->name('movement-history');
    Route::get('/users-permissions', [DashboardController::class, 'usersPermissions'])->middleware('role:admin')->name('users-permissions');
    Route::get('/gemini-assistant', [DashboardController::class, 'geminiAssistant'])->name('gemini-assistant');
    Route::post('/assets', [AssetManagementController::class, 'store'])->middleware('role:admin,manager,storekeeper')->name('assets.store');
    Route::post('/assets/{asset}/issue', [AssetManagementController::class, 'issue'])->middleware('role:admin,manager,storekeeper')->name('assets.issue');
    Route::post('/assets/{asset}/return', [AssetManagementController::class, 'return'])->middleware('role:admin,manager,storekeeper')->name('assets.return');
    Route::post('/assets/{asset}/transfer', [AssetManagementController::class, 'transfer'])->middleware('role:admin,manager')->name('assets.transfer');
    Route::post('/assets/{asset}/status', [AssetManagementController::class, 'status'])->middleware('role:admin,manager,storekeeper')->name('assets.status');
    Route::get('/users', [UserManagementController::class, 'index'])->middleware('role:admin')->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->middleware('role:admin')->name('users.store');
});

Route::get('/test', function () {
    return view('test');
});

Route::post('/api/gemini', GeminiController::class)->name('gemini.generate');
