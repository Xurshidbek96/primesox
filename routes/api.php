<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\Settings\AnalyticController;
use App\Http\Controllers\Admin\Settings\BusinessInformationController;
use App\Http\Controllers\Admin\Settings\CasesController;
use App\Http\Controllers\Admin\Settings\DocumentController;
use App\Http\Controllers\Admin\Settings\MenuController;
use App\Http\Controllers\Home\MenuController as HomeMenuController;
use App\Http\Controllers\Admin\Settings\SeoController;
use App\Http\Controllers\Admin\Settings\SideMenuController;
use App\Http\Controllers\Admin\Settings\SocialMediaController;
use App\Http\Controllers\Admin\Settings\UseLinksController;
use App\Http\Controllers\Admin\SiteManagerController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FilterController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ResellerController;
use App\Http\Controllers\Admin\UseCaseController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Cabinet\BuyProxyController;
use App\Http\Controllers\Cabinet\ProfileController;
use App\Http\Controllers\Cabinet\ReferalController;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Home\SettingsController;
use App\Http\Controllers\Payments\TransactionsController;
use App\Http\Controllers\Payments\WebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/auth/register', [AuthController::class, 'postRegister']);
Route::post('/auth/login', [AuthController::class, 'postLogin']);
Route::post('/auth/byGoogle', [AuthController::class, 'postByGoogle']);
// Route::post('/auth/googleReturnUser', [AuthController::class, 'googleReturnUser']);

//payments webhook urls
Route::post('/payment/callback/cryptomus', [WebhookController::class, 'cryptomus']);
Route::post('/payment/callback/enot', [WebhookController::class, 'enot']);

// Home Routes 

Route::auto('home', HomeController::class);
Route::get('settings/{table}', [SettingsController::class, 'settings']) ;

//Publish
Route::get('/home/menu/show', [HomeMenuController::class, 'show']);
Route::get('/documents/show/{id}', [DocumentController::class, 'getShow']);

// Admin Routes
Route::prefix('admin')->middleware(['auth:sanctum', 'role:SuperAdmin|admin'])->name('admin.')->group(function () {
    Route::auto('/client', ClientController::class);
    Route::auto('/filter', FilterController::class);
    Route::auto('/order', OrderController::class);
    Route::auto('/reseller', ResellerController::class);
    Route::auto('/message', MessageController::class);

    //settings api
    Route::prefix('settings')->group(function () {
        Route::auto('business', BusinessInformationController::class);
        Route::auto('social-media', SocialMediaController::class);
        Route::auto('analytic', AnalyticController::class);
        Route::auto('document', DocumentController::class);
        Route::auto('seo', SeoController::class);
        Route::auto('menu', MenuController::class);
        Route::auto('cases', CasesController::class);
        Route::auto('side-menu', SideMenuController::class);
        Route::auto('use-link', UseLinksController::class);
    });

    Route::apiResources([
        'tags' => TagController::class,
        'categories' => CategoryController::class,
        'sub_categories' => SubCategoryController::class,
        'posts' => PostController::class,
        'testimonials' => TestimonialController::class,
        'plans' => PlanController::class,
        'faqs' => FaqController::class,
        'blogs' => BlogController::class,
        'partners' => PartnerController::class,
        'coupons' => CouponController::class,
        'site_managers' => SiteManagerController::class,
        'use_cases' => UseCaseController::class,
    ]);

    Route::post('categoryUpdate/{category}', [CategoryController::class, 'categoryUpdate']);
    Route::post('subCategoryUpdate/{subCategory}', [SubCategoryController::class, 'subCategoryUpdate']);
    Route::post('postUpdate/{post}', [PostController::class, 'postUpdate']);
    Route::post('testimonialUpdate/{testimonial}', [TestimonialController::class, 'testimonialUpdate']);
    Route::post('blogUpdate/{blog}', [BlogController::class, 'blogUpdate']);
    Route::post('partnerUpdate/{partner}', [PartnerController::class, 'partnerUpdate']);
    Route::post('useCaseUpdate/{useCase}', [UseCaseController::class, 'useCaseUpdate']);

    Route::get('/show', [AdminController::class, 'show']);
    Route::get('/me', [AdminController::class, 'me']);
    Route::post('/addAdmin', [AdminController::class, 'addAdmin']);
    Route::put('/editAdmin', [AdminController::class, 'editAdmin']);
    Route::delete('/deleteAdmin/{id}', [AdminController::class, 'deleteAdmin']);
});

// Cabinet Routes
Route::prefix('cabinet')->middleware(['auth:sanctum'])->group(function () {
    Route::auto('profile', ProfileController::class);
    Route::auto('proxy', BuyProxyController::class);
    Route::auto('referal', ReferalController::class);
    Route::get('/payments/show/{page}', [TransactionsController::class, 'show']);
});

Route::get('/artisan/{name}', function ($name) {
    \Artisan::call($name);
    return 'OK';
});
