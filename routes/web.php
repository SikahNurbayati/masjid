<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ArismaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminDonationController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\FcmController;

// Public pages
Route::get('/', HomeController::class)->name('home');
Route::get('/profile', ProfileController::class)->name('profile');
Route::get('/activities', ActivitiesController::class)->name('activities');
Route::get('/activities/{type}/{id}', [ActivitiesController::class, 'show'])->name('activities.show');
Route::get('/arisma', ArismaController::class)->name('arisma');
Route::get('/donation', [DonationController::class, 'index'])->name('donation');
Route::post('/donation', [DonationController::class, 'store']);
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store']);

// FCM register endpoint (digunakan oleh client untuk mendaftarkan token)
Route::post('/fcm/register', [FcmController::class, 'register'])->name('fcm.register');

// Admin pages protected by admin.role middleware.
// Catatan untuk tim: middleware 'admin.role' harus diimplementasikan supaya routing ini terlindungi.
Route::prefix('admin')->middleware(['admin.role'])->group(function () {
	Route::get('/donations', AdminDonationController::class)->name('admin.donations');
	Route::get('/messages', AdminMessageController::class)->name('admin.messages');
});
