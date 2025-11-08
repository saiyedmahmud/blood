<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\EligibleController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DonorController;

// Landing page / public home
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    $announcements = \App\Models\Announcement::where('is_active', true)->latest()->take(3)->get();
    return view('welcome', compact('announcements'));
})->name('welcome');

// Public donor profile
Route::get('/donors/{user}', [DonorController::class, 'show'])->name('donors.show');

// Auth
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
    Route::get('/eligible', [EligibleController::class, 'index'])->name('eligible.index');

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', AdminUserController::class)->except(['show']);
        Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class)->except(['show']);
    });

    // Donation Requests
    Route::get('/donation-requests', [\App\Http\Controllers\DonationRequestController::class, 'index'])->name('donation-requests.index');
    Route::get('/donation-requests/create/{user}', [\App\Http\Controllers\DonationRequestController::class, 'create'])->name('donation-requests.create');
    Route::post('/donation-requests', [\App\Http\Controllers\DonationRequestController::class, 'store'])->name('donation-requests.store');
    Route::post('/donation-requests/{donationRequest}/accept', [\App\Http\Controllers\DonationRequestController::class, 'accept'])->name('donation-requests.accept');
    Route::post('/donation-requests/{donationRequest}/reject', [\App\Http\Controllers\DonationRequestController::class, 'reject'])->name('donation-requests.reject');
});
