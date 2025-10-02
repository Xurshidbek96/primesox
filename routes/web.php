<?php

/**
 * Web Routes Configuration
 * 
 * This file defines all web routes for the PrimeSox application.
 * These routes are loaded by the RouteServiceProvider and assigned to the "web" middleware group.
 * Web routes typically handle browser-based requests and return HTML views.
 */

// ============================================================================
// CONTROLLER IMPORTS
// ============================================================================

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ============================================================================
// PUBLIC WEB ROUTES
// ============================================================================

/**
 * Welcome/Home Page Route
 * 
 * Displays the main welcome page of the application.
 * This is typically the landing page that users see when they visit the root URL.
 * 
 * @return \Illuminate\View\View
 */
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ============================================================================
// AUTHENTICATION WEB ROUTES
// ============================================================================

/**
 * Login Page Route
 * 
 * This route handles requests to the login page.
 * Currently returns a simple "Unauthorized" message instead of a proper login form.
 * 
 * Note: This route is named 'login' which is required by Laravel's authentication system
 * for redirecting unauthenticated users. Consider implementing a proper login view
 * instead of just printing "Unauthorized".
 * 
 * @return string
 */
Route::get('/login', function () {
    return response('Unauthorized', 401)
        ->header('Content-Type', 'text/plain');
})->name('login');

// ============================================================================
// ADDITIONAL WEB ROUTES
// ============================================================================

/**
 * Future web routes can be added here as needed.
 * Consider adding routes for:
 * - Registration page
 * - Password reset pages  
 * - Terms of service
 * - Privacy policy
 * - Contact page
 * - About page
 */