<?php

/**
 * API Routes Configuration
 * 
 * This file defines all API routes for the PrimeSox application.
 * Routes are organized by functionality and protected by appropriate middleware.
 * All routes are automatically prefixed with '/api' by Laravel.
 */

// ============================================================================
// CONTROLLER IMPORTS - ADMIN SECTION
// ============================================================================

// Admin Core Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\FilterController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ResellerController;

// Admin Content Management Controllers
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UseCaseController;
use App\Http\Controllers\Admin\SiteManagerController;

// Admin Settings Controllers
use App\Http\Controllers\Admin\Settings\AnalyticController;
use App\Http\Controllers\Admin\Settings\BusinessInformationController;
use App\Http\Controllers\Admin\Settings\CasesController;
use App\Http\Controllers\Admin\Settings\DocumentController;
use App\Http\Controllers\Admin\Settings\MenuController;
use App\Http\Controllers\Admin\Settings\SeoController;
use App\Http\Controllers\Admin\Settings\SideMenuController;
use App\Http\Controllers\Admin\Settings\SocialMediaController;
use App\Http\Controllers\Admin\Settings\UseLinksController;

// ============================================================================
// CONTROLLER IMPORTS - PUBLIC SECTION
// ============================================================================

// Authentication Controllers
use App\Http\Controllers\Auth\AuthController;

// Home/Public Controllers
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Home\MenuController as HomeMenuController;
use App\Http\Controllers\Home\SettingsController;

// User Cabinet Controllers
use App\Http\Controllers\Cabinet\BuyProxyController;
use App\Http\Controllers\Cabinet\ProfileController;
use App\Http\Controllers\Cabinet\ReferalController;

// Payment Controllers
use App\Http\Controllers\Payments\TransactionsController;
use App\Http\Controllers\Payments\WebhookController;

// ============================================================================
// LARAVEL CORE IMPORTS
// ============================================================================

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// ============================================================================
// DEFAULT LARAVEL SANCTUM ROUTE
// ============================================================================

/**
 * Get authenticated user information
 * Requires: sanctum authentication
 */
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ============================================================================
// AUTHENTICATION ROUTES (PUBLIC)
// ============================================================================

/**
 * User Authentication Routes
 * These routes handle user registration, login, and social authentication
 */
Route::prefix('auth')->group(function () {
    // User registration
    Route::post('/register', [AuthController::class, 'postRegister']);
    
    // User login
    Route::post('/login', [AuthController::class, 'postLogin']);
    
    // Google OAuth authentication
    Route::post('/byGoogle', [AuthController::class, 'postByGoogle']);
    
    // Note: Google return user route is commented out
    // Route::post('/googleReturnUser', [AuthController::class, 'googleReturnUser']);
});

// ============================================================================
// PAYMENT WEBHOOK ROUTES (PUBLIC)
// ============================================================================

/**
 * Payment Gateway Webhook Routes
 * These routes handle payment notifications from external payment providers
 * No authentication required as they come from external services
 */
Route::prefix('payment/callback')->group(function () {
    // Cryptomus payment gateway webhook
    Route::post('/cryptomus', [WebhookController::class, 'cryptomus']);
    
    // Enot payment gateway webhook
    Route::post('/enot', [WebhookController::class, 'enot']);
});

// ============================================================================
// PUBLIC HOME/FRONTEND ROUTES
// ============================================================================

/**
 * Public Frontend Routes
 * These routes serve content to the public website
 */
Route::prefix('home')->group(function () {
    // Auto-generated routes for HomeController
    Route::auto('/', HomeController::class);
    
    // Main menu display
    Route::get('/menu/show', [HomeMenuController::class, 'show']);
});

/**
 * Public Settings Route
 * Retrieves settings data for specified table
 */
Route::get('settings/{table}', [SettingsController::class, 'settings']);

/**
 * Public Document Display Route
 * Shows specific document by ID
 */
Route::get('/documents/show/{id}', [DocumentController::class, 'getShow']);

// ============================================================================
// ADMIN ROUTES (PROTECTED)
// ============================================================================

/**
 * Admin Panel Routes
 * Requires: sanctum authentication + SuperAdmin or admin role
 * All routes are prefixed with 'admin' and named with 'admin.' prefix
 */
Route::prefix('admin')
    ->middleware(['auth:sanctum', 'role:SuperAdmin|admin'])
    ->name('admin.')
    ->group(function () {
        
        // ====================================================================
        // ADMIN CORE MANAGEMENT ROUTES
        // ====================================================================
        
        // Client management
        Route::auto('/client', ClientController::class);
        
        // Filter management
        Route::auto('/filter', FilterController::class);
        
        // Order management
        Route::auto('/order', OrderController::class);
        
        // Reseller management
        Route::auto('/reseller', ResellerController::class);
        
        // Message management
        Route::auto('/message', MessageController::class);

        // ====================================================================
        // ADMIN SETTINGS ROUTES
        // ====================================================================
        
        /**
         * Admin Settings Management
         * All settings routes are grouped under 'settings' prefix
         */
        Route::prefix('settings')->group(function () {
            // Business information settings
            Route::auto('business', BusinessInformationController::class);
            
            // Social media settings
            Route::auto('social-media', SocialMediaController::class);
            
            // Analytics settings
            Route::auto('analytic', AnalyticController::class);
            
            // Document management
            Route::auto('document', DocumentController::class);
            
            // SEO settings
            Route::auto('seo', SeoController::class);
            
            // Menu management
            Route::auto('menu', MenuController::class);
            
            // Use cases management
            Route::auto('cases', CasesController::class);
            
            // Side menu management
            Route::auto('side-menu', SideMenuController::class);
            
            // Useful links management
            Route::auto('use-link', UseLinksController::class);
        });

        // ====================================================================
        // ADMIN CONTENT MANAGEMENT API RESOURCES
        // ====================================================================
        
        /**
         * RESTful API Resources for Content Management
         * These routes provide full CRUD operations for various content types
         */
        Route::apiResources([
            'tags' => TagController::class,                    // Tag management
            'categories' => CategoryController::class,          // Category management
            'sub_categories' => SubCategoryController::class,   // Subcategory management
            'posts' => PostController::class,                  // Post management
            'testimonials' => TestimonialController::class,    // Testimonial management
            'plans' => PlanController::class,                  // Plan management
            'faqs' => FaqController::class,                    // FAQ management
            'blogs' => BlogController::class,                  // Blog management
            'partners' => PartnerController::class,            // Partner management
            'coupons' => CouponController::class,              // Coupon management
            'site_managers' => SiteManagerController::class,   // Site manager management
            'use_cases' => UseCaseController::class,           // Use case management
        ]);

        // ====================================================================
        // ADMIN CONTENT UPDATE ROUTES
        // ====================================================================
        
        /**
         * Special Update Routes for Content with File Uploads
         * These routes handle updates that may include file uploads
         */
        Route::post('categoryUpdate/{category}', [CategoryController::class, 'categoryUpdate']);
        Route::post('subCategoryUpdate/{subCategory}', [SubCategoryController::class, 'subCategoryUpdate']);
        Route::post('postUpdate/{post}', [PostController::class, 'postUpdate']);
        Route::post('testimonialUpdate/{testimonial}', [TestimonialController::class, 'testimonialUpdate']);
        Route::post('blogUpdate/{blog}', [BlogController::class, 'blogUpdate']);
        Route::post('partnerUpdate/{partner}', [PartnerController::class, 'partnerUpdate']);
        Route::post('useCaseUpdate/{useCase}', [UseCaseController::class, 'useCaseUpdate']);

        // ====================================================================
        // ADMIN USER MANAGEMENT ROUTES
        // ====================================================================
        
        /**
         * Admin User Management Routes
         * Handle admin user operations and profile management
         */
        // Get all admin users
        Route::get('/show', [AdminController::class, 'show']);
        
        // Get current admin user info
        Route::get('/me', [AdminController::class, 'me']);
        
        // Add new admin user
        Route::post('/addAdmin', [AdminController::class, 'addAdmin']);
        
        // Update admin user
        Route::put('/editAdmin', [AdminController::class, 'editAdmin']);
        
        // Delete admin user
        Route::delete('/deleteAdmin/{id}', [AdminController::class, 'deleteAdmin']);
    });

// ============================================================================
// USER CABINET ROUTES (PROTECTED)
// ============================================================================

/**
 * User Cabinet/Dashboard Routes
 * Requires: sanctum authentication
 * All routes are prefixed with 'cabinet'
 */
Route::prefix('cabinet')
    ->middleware(['auth:sanctum'])
    ->group(function () {
        
        // User profile management
        Route::auto('profile', ProfileController::class);
        
        // Proxy purchase and management
        Route::auto('proxy', BuyProxyController::class);
        
        // Referral system management
        Route::auto('referal', ReferalController::class);
        
        // User payment history (paginated)
        Route::get('/payments/show/{page}', [TransactionsController::class, 'show']);
    });

// ============================================================================
// DEVELOPMENT/UTILITY ROUTES
// ============================================================================

/**
 * Artisan Command Route (Development Only)
 * WARNING: This should be removed in production for security reasons
 * Allows running artisan commands via HTTP request
 */
Route::get('/artisan/{name}', function ($name) {
    Artisan::call($name);
    return 'OK';
});
