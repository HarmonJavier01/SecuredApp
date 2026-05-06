<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TwoFactorController;
use Illuminate\Support\Facades\Route;

// Public Welcome Page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Temporary Database Fix Route (Run this once)
Route::get('/fix-database', function () {
    try {
        // Manually adding columns if they don't exist
        \Illuminate\Support\Facades\Schema::table('users', function ($table) {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('password');
            }
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'two_factor_secret')) {
                $table->text('two_factor_secret')->nullable()->after('role');
            }
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false)->after('two_factor_secret');
            }
        });
        
        return "Database columns verified/added successfully! <a href='/2fa/setup'>Go back to 2FA Setup</a>";
    } catch (\Exception $e) {
        return "Fix failed: " . $e->getMessage();
    }
});

// Guest Routes (Login/Register)
Route::middleware('guest')->group(function () {
    Route::get('/register', function () { return view('auth.register'); })->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', function () { return view('auth.login'); })->name('login');
    // Requirement: Apply rate limiting (throttle:5,1) to the login route
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Authenticated Routes
Route::middleware(['auth', '2fa'])->group(function () {
    
    // Home Page (Accessible only after auth and 2FA if enabled)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // 2FA Setup
    Route::get('/2fa/setup', [TwoFactorController::class, 'showSetup'])->name('2fa.setup');
    Route::post('/2fa/enable', [TwoFactorController::class, 'enable'])->name('2fa.enable');
    Route::get('/2fa/enable', function() { return redirect()->route('2fa.setup'); });

    // Admin Only Routes (RBAC)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// 2FA Challenge (Excluded from 2fa middleware to avoid loops)
Route::middleware('auth')->group(function () {
    Route::get('/2fa/challenge', [TwoFactorController::class, 'showChallenge'])->name('2fa.challenge');
    Route::post('/2fa/verify', [TwoFactorController::class, 'verify'])->name('2fa.verify');
});
