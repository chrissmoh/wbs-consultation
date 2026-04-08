<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ConsultationRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ResearchTopicController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SlotController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Public\ConsultationController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');

Route::prefix('consultation')->name('consultation.')->group(function () {
    Route::get('/request', [ConsultationController::class, 'create'])->name('create');
    Route::post('/request', [ConsultationController::class, 'store'])->name('store');
    Route::get('/confirmation/{token}', [ConsultationController::class, 'confirmation'])->name('confirmation');
    Route::get('/track', [ConsultationController::class, 'trackForm'])->name('track.form');
    Route::post('/track', [ConsultationController::class, 'trackLookup'])->name('track.lookup');
    Route::get('/track/{token}', [ConsultationController::class, 'track'])->name('track');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Admin Routes (Authenticated)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Announcements (public home page)
    Route::prefix('announcements')->name('announcements.')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
        Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
        Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
        Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
        Route::patch('/{announcement}/toggle-home', [AnnouncementController::class, 'toggleHome'])->name('toggle-home');
    });

    // Consultation Requests
    Route::prefix('requests')->name('requests.')->group(function () {
        Route::get('/', [ConsultationRequestController::class, 'index'])->name('index');
        Route::get('/{consultationRequest}', [ConsultationRequestController::class, 'show'])->name('show');
        Route::patch('/{consultationRequest}/status', [ConsultationRequestController::class, 'updateStatus'])->name('update-status');
        Route::delete('/{consultationRequest}', [ConsultationRequestController::class, 'destroy'])->name('destroy');
    });

    // Schedules
    Route::prefix('schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::get('/create/{consultationRequest}', [ScheduleController::class, 'create'])->name('create');
        Route::post('/', [ScheduleController::class, 'store'])->name('store');
        Route::get('/{schedule}', [ScheduleController::class, 'show'])->name('show');
        Route::patch('/{schedule}/complete', [ScheduleController::class, 'complete'])->name('complete');
        Route::patch('/{schedule}/no-show', [ScheduleController::class, 'noShow'])->name('no-show');
    });

    // Time Slots
    Route::prefix('slots')->name('slots.')->group(function () {
        Route::get('/', [SlotController::class, 'index'])->name('index');
        Route::get('/create', [SlotController::class, 'create'])->name('create');
        Route::post('/', [SlotController::class, 'store'])->name('store');
        Route::get('/{slot}/edit', [SlotController::class, 'edit'])->name('edit');
        Route::put('/{slot}', [SlotController::class, 'update'])->name('update');
        Route::delete('/{slot}', [SlotController::class, 'destroy'])->name('destroy');
        Route::patch('/{slot}/toggle', [SlotController::class, 'toggle'])->name('toggle');
    });

    // Research Topics
    Route::prefix('topics')->name('topics.')->group(function () {
        Route::get('/', [ResearchTopicController::class, 'index'])->name('index');
        Route::get('/create', [ResearchTopicController::class, 'create'])->name('create');
        Route::post('/', [ResearchTopicController::class, 'store'])->name('store');
        Route::get('/{researchTopic}/edit', [ResearchTopicController::class, 'edit'])->name('edit');
        Route::put('/{researchTopic}', [ResearchTopicController::class, 'update'])->name('update');
        Route::delete('/{researchTopic}', [ResearchTopicController::class, 'destroy'])->name('destroy');
    });

    // Students
    Route::prefix('students')->name('students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/{student}', [StudentController::class, 'show'])->name('show');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export', [ReportController::class, 'export'])->name('export');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Settings
    Route::get('/settings', [SettingsController::class, 'show'])->name('settings');
    Route::patch('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-email', [SettingsController::class, 'sendTestEmail'])->name('settings.test-email');
    Route::post('/settings/admins', [SettingsController::class, 'storeAdmin'])->name('settings.admins.store');
    Route::patch('/settings/admins/{admin}/status', [SettingsController::class, 'toggleAdminStatus'])->name('settings.admins.status');

    // Redirect /admin to dashboard
    Route::redirect('/', '/admin/dashboard');
});

// Redirect authenticated users to admin dashboard
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
