<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Client;
use App\Http\Controllers\PublicPageController;

// Landing
Route::get('/', fn() => view('welcome'))->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

    // Email verification (accessible without auth)
    Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, 'verify'])->name('verification.verify');
    Route::get('/email/verify', [VerifyEmailController::class, 'notice'])->name('verification.notice');
    Route::post('/email/resend', [VerifyEmailController::class, 'resend'])->name('verification.resend');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Track (public)
Route::post('/track/click/{linkId}', [PublicPageController::class, 'trackClick'])->name('track.click');
Route::post('/track/view/{username}', [PublicPageController::class, 'trackView'])->name('track.view');

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [Admin\DashboardController::class, 'notifications'])->name('notifications');
    Route::resource('users', Admin\UserController::class)->except(['create','store']);
    Route::patch('users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
    Route::get('pages', [Admin\PageController::class, 'index'])->name('pages.index');
    Route::delete('pages/{page}', [Admin\PageController::class, 'destroy'])->name('pages.destroy');
    Route::get('analytics', [Admin\AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    Route::get('announcements', [Admin\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('announcements', [Admin\AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('announcements/{announcement}', [Admin\AnnouncementController::class, 'destroy'])->name('announcements.destroy');
});

// Client
Route::middleware(['auth', 'client'])->prefix('dashboard')->name('client.')->group(function () {
    Route::get('/', [Client\DashboardController::class, 'index'])->name('dashboard');

    Route::get('links', [Client\LinkController::class, 'index'])->name('pages.index');
    Route::post('links', [Client\LinkController::class, 'store'])->name('links.store');
    Route::get('links/{link}/edit', [Client\LinkController::class, 'edit'])->name('links.edit');
    Route::put('links/{link}', [Client\LinkController::class, 'update'])->name('links.update');
    Route::delete('links/{link}', [Client\LinkController::class, 'destroy'])->name('links.destroy');
    Route::patch('links/{link}/toggle', [Client\LinkController::class, 'toggle'])->name('links.toggle');
    Route::post('links/reorder', [Client\LinkController::class, 'reorder'])->name('links.reorder');

    Route::get('appearance', [Client\AppearanceController::class, 'index'])->name('appearance');
    Route::put('appearance', [Client\AppearanceController::class, 'update'])->name('appearance.update');

    Route::get('analytics', [Client\AnalyticsController::class, 'index'])->name('analytics');
    Route::get('profile', [Client\ProfileController::class, 'index'])->name('profile');
    Route::put('profile', [Client\ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [Client\ProfileController::class, 'changePassword'])->name('profile.password');
    Route::delete('profile/delete-account', [Client\ProfileController::class, 'deleteAccount'])->name('profile.delete');
    Route::get('settings', [Client\ProfileController::class, 'settings'])->name('settings');
});

// Public page (last - catch-all)
Route::get('/{username}', [PublicPageController::class, 'show'])->name('public.page')
    ->where('username', '[a-zA-Z0-9_]+');
