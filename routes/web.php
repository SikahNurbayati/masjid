<?php

use App\Http\Controllers\ActivitiesController;
use App\Filament\Clusters\Cms\Resources\ContactMessages\ContactMessageResource;
use App\Http\Controllers\ArismaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\FcmController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PrayerTimesController;
use App\Http\Controllers\ProfileController;
use App\Support\PanelEntry;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', HomeController::class)->name('home');
Route::get('/profile', ProfileController::class)->name('profile');
Route::get('/activities', ActivitiesController::class)->name('activities');
Route::get('/activities/{type}/{id}', [ActivitiesController::class, 'show'])->name('activities.show');
Route::get('/arisma', ArismaController::class)->name('arisma');
Route::get('/donation', [DonationController::class, 'index'])->name('donation');
Route::post('/donation', [DonationController::class, 'store'])->name('donation.store');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store']);

Route::get('/api/prayer-times', PrayerTimesController::class)->name('api.prayer-times');

// FCM register endpoint (digunakan oleh client untuk mendaftarkan token)
Route::get('/fcm/config', [FcmController::class, 'config'])->name('fcm.config');
Route::post('/fcm/register', [FcmController::class, 'register'])->name('fcm.register');

$adminPanelPath = trim((string) config('masjid.admin_panel_path', 'admin'), '/') ?: 'admin';

// Masuk panel: hanya lewat path yang dikonfigurasi (bukan tebak /admin).
Route::get("/{$adminPanelPath}/sign-in", function () {
    if (Auth::check()) {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    PanelEntry::grant();

    return redirect()->route('filament.admin.auth.login');
})->name('admin.sign-in');

Route::prefix($adminPanelPath)->middleware(['panel.entry', 'admin.role'])->group(function () {
    Route::get('/messages', fn () => redirect()->to(ContactMessageResource::getUrl('index')))
        ->name('admin.messages');
});
