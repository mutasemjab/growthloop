<?php

use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\SuggestionsController;
use App\Http\Controllers\Admin\AdminBusinessController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSuggestionsController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContentStudioController;
use App\Http\Controllers\GrowthPlanController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ReelController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']], function () {

// ─── Auth ────────────────────────────────────────────────────────────────────
Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',   [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout',  [LoginController::class, 'logout'])->name('logout');

Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// ─── Public: QR Check-in ─────────────────────────────────────────────────────
Route::prefix('checkin')->name('checkin.')->group(function () {
    Route::get('{token}',  [CheckinController::class, 'scan'])->name('scan');
    Route::post('{token}', [CheckinController::class, 'submit'])->name('submit');
});

// ─── Public: Customer Loyalty Portal ─────────────────────────────────────────
Route::get('/c/{token}', [CustomerPortalController::class, 'show'])->name('customer.portal');

// ─── Root ─────────────────────────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('home');

// ─── Business setup (auth only, no has.business required) ────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/business/create', [BusinessController::class, 'create'])->name('business.create');
    Route::post('/business',       [BusinessController::class, 'store'])->name('business.store');
});

// ─── Merchant Panel (auth + has.business) ────────────────────────────────────
Route::middleware(['auth', 'has.business'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/settings', [BusinessController::class, 'settings'])->name('business.settings');
    Route::put('/settings', [BusinessController::class, 'update'])->name('business.update');

    Route::get('/customers',                        [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/new',                    [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers',                       [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}',             [CustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers/{customer}/points',     [CustomerController::class, 'addPoints'])->name('customers.points');
    Route::post('/customers/{customer}/redeem',     [CustomerController::class, 'redeemReward'])->name('customers.redeem');

    Route::get('/rewards',                          [RewardController::class, 'index'])->name('rewards.index');
    Route::post('/rewards',                         [RewardController::class, 'store'])->name('rewards.store');
    Route::patch('/rewards/{reward}/toggle',        [RewardController::class, 'toggle'])->name('rewards.toggle');
    Route::delete('/rewards/{reward}',              [RewardController::class, 'destroy'])->name('rewards.destroy');

    Route::get('/qr-codes', [QrCodeController::class, 'index'])->name('qr.index');

    Route::get('/suggestions',                          [SuggestionsController::class, 'index'])->name('suggestions.index');
    Route::post('/suggestions/{suggestion}/dismiss',    [SuggestionsController::class, 'dismiss'])->name('suggestions.dismiss');
    Route::post('/suggestions/{suggestion}/implement',  [SuggestionsController::class, 'implement'])->name('suggestions.implement');
    Route::post('/suggestions/refresh',                 [SuggestionsController::class, 'refresh'])->name('suggestions.refresh');

    // ── Phase 2: Growth Engine ────────────────────────────────────────────────
    Route::get('/growth-plan',          [GrowthPlanController::class, 'index'])->name('growth.index');
    Route::post('/growth-plan/generate',[GrowthPlanController::class, 'generate'])->name('growth.generate');

    // ── Phase 2: Content Studio ───────────────────────────────────────────────
    Route::get('/content-studio',          [ContentStudioController::class, 'index'])->name('content.index');
    Route::post('/content-studio/generate',[ContentStudioController::class, 'generate'])->name('content.generate');

    // ── Phase 2: Reel Ideas ───────────────────────────────────────────────────
    Route::get('/reels',          [ReelController::class, 'index'])->name('reels.index');
    Route::post('/reels/generate',[ReelController::class, 'generate'])->name('reels.generate');

    // ── Phase 2: Campaigns ────────────────────────────────────────────────────
    Route::get('/campaigns',                        [CampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/create',                 [CampaignController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns',                       [CampaignController::class, 'store'])->name('campaigns.store');
    Route::get('/campaigns/{campaign}',             [CampaignController::class, 'show'])->name('campaigns.show');
    Route::patch('/campaigns/{campaign}/status',    [CampaignController::class, 'updateStatus'])->name('campaigns.status');
    Route::delete('/campaigns/{campaign}',          [CampaignController::class, 'destroy'])->name('campaigns.destroy');
});

// ─── Admin Panel (auth + is.admin) ───────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'is.admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('businesses',              [AdminBusinessController::class, 'index'])->name('businesses.index');
    Route::get('businesses/{business}',   [AdminBusinessController::class, 'show'])->name('businesses.show');
    Route::patch('businesses/{business}', [AdminBusinessController::class, 'update'])->name('businesses.update');

    Route::get('users',             [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}',    [AdminUserController::class, 'update'])->name('users.update');

    Route::get('suggestions',                           [AdminSuggestionsController::class, 'index'])->name('suggestions.index');
    Route::post('suggestions/generate/{business}',      [AdminSuggestionsController::class, 'generate'])->name('suggestions.generate');
});

});
