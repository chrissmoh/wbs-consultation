<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\PublicationController;
use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\ProgramController;
use App\Http\Controllers\Api\AdmissionController;
use App\Http\Controllers\Api\InternshipApplicationController;
use App\Http\Controllers\Api\ConsultationRequestController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\UserDashboardController;
use App\Http\Controllers\Api\ConsultantController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\WebsiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Authentication Routes (No Auth Required)
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [RegisterController::class, 'register']);

// Protected Authentication Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    
    // User Dashboard Endpoints
    Route::get('/user/dashboard', [UserDashboardController::class, 'dashboard']);
    Route::get('/user/requests', [UserDashboardController::class, 'userRequests']);
    Route::get('/user/schedules', [UserDashboardController::class, 'userSchedules']);
    Route::get('/user/payments', [UserDashboardController::class, 'userPayments']);
    Route::patch('/user/profile', [UserDashboardController::class, 'updateProfile']);
    
    // Payment Endpoints
    Route::post('/payments/create', [PaymentController::class, 'createPayment']);
    Route::post('/payments/stripe', [PaymentController::class, 'processStripePayment']);
    Route::get('/payments/receipt/{paymentId}', [PaymentController::class, 'getReceipt']);
    Route::get('/payments', [PaymentController::class, 'userPayments']);
    
    // Admin Dashboard Endpoints
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'getDashboard']);
        Route::get('/consultation-requests', [AdminDashboardController::class, 'getConsultationRequests']);
        Route::get('/schedules', [AdminDashboardController::class, 'getSchedules']);
        Route::get('/statistics', [AdminDashboardController::class, 'getStatistics']);
        
        // Analytics Endpoints
        Route::get('/analytics/dashboard', [AnalyticsController::class, 'dashboard']);
        Route::get('/analytics/report', [AnalyticsController::class, 'report']);
        Route::get('/analytics/export', [AnalyticsController::class, 'export']);
        Route::get('/payments/statistics', [PaymentController::class, 'statistics']);
    });
    
    // Consultant Management (Admin only)
    Route::prefix('consultants')->group(function () {
        Route::post('/', [ConsultantController::class, 'store']);
        Route::put('/{id}', [ConsultantController::class, 'update']);
        Route::delete('/{id}', [ConsultantController::class, 'destroy']);
    });
});

// Public API Endpoints
Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{slug}', [ServiceController::class, 'show']);

Route::get('/publications', [PublicationController::class, 'index']);
Route::get('/publications/{slug}', [PublicationController::class, 'show']);

Route::get('/announcements', [AnnouncementController::class, 'index']);

Route::get('/programs', [ProgramController::class, 'index']);
Route::get('/programs/{slug}', [ProgramController::class, 'show']);

Route::get('/admissions', [AdmissionController::class, 'index']);

// Public Consultant Endpoints
Route::get('/consultants', [ConsultantController::class, 'index']);
Route::get('/consultants/{id}', [ConsultantController::class, 'show']);
Route::get('/consultants/{id}/availability', [ConsultantController::class, 'availability']);

// Form Submission Endpoints
Route::post('/internship-applications', [InternshipApplicationController::class, 'store']);
Route::get('/internship-applications', [InternshipApplicationController::class, 'index']);

Route::post('/consultation-requests', [ConsultationRequestController::class, 'store']);
Route::get('/consultation-requests', [ConsultationRequestController::class, 'index']);

Route::post('/contact', [ContactController::class, 'store']);

// Website Content API Routes
Route::prefix('website')->group(function () {
    Route::get('/home-page', [WebsiteController::class, 'getHomePage']);
    Route::get('/about-page', [WebsiteController::class, 'getAboutPage']);
    Route::get('/portfolios', [WebsiteController::class, 'getPortfolios']);
    Route::get('/trainings', [WebsiteController::class, 'getTrainings']);
    Route::get('/news', [WebsiteController::class, 'getNews']);
    Route::get('/admissions', [WebsiteController::class, 'getAdmissions']);
    Route::get('/featured', [WebsiteController::class, 'getFeaturedContent']);
});
