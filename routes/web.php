<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserSettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/pricing', [PaymentController::class, 'pricing'])->name('pricing');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Projects
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create')->middleware('check.plan');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store')->middleware(['check.plan', 'throttle:uploads']);
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::get('/projects/{project}/status', [ProjectController::class, 'status'])->name('projects.status');
    Route::post('/projects/{project}/reprocess', [ProjectController::class, 'reprocess'])->name('projects.reprocess');

    // SOP Steps management
    Route::put('/projects/{project}/steps/{step}', [ProjectController::class, 'updateStep'])->name('projects.steps.update');
    Route::delete('/projects/{project}/steps/{step}', [ProjectController::class, 'deleteStep'])->name('projects.steps.delete');
    Route::post('/projects/{project}/steps', [ProjectController::class, 'addStep'])->name('projects.steps.add');
    Route::post('/projects/{project}/steps/reorder', [ProjectController::class, 'reorderSteps'])->name('projects.steps.reorder');

    // Export
    Route::get('/projects/{project}/export/{format}', [ProjectController::class, 'export'])->name('projects.export');

    // Payments
    Route::post('/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
    Route::get('/payment/paypal/success', [PaymentController::class, 'paypalSuccess'])->name('payment.paypal.success');
    Route::post('/coupon/validate', [PaymentController::class, 'validateCoupon'])->name('coupon.validate');
    Route::get('/payment/history', [PaymentController::class, 'history'])->name('payment.history');

    // User Settings
    Route::get('/settings', [UserSettingsController::class, 'index'])->name('settings');
    Route::put('/settings/profile', [UserSettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::put('/settings/password', [UserSettingsController::class, 'updatePassword'])->name('settings.password');
    Route::get('/settings/exports', [UserSettingsController::class, 'exportHistory'])->name('settings.exports');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Plans
    Route::get('/plans', [AdminController::class, 'plans'])->name('plans');
    Route::get('/plans/create', [AdminController::class, 'createPlan'])->name('plans.create');
    Route::post('/plans', [AdminController::class, 'storePlan'])->name('plans.store');
    Route::get('/plans/{plan}/edit', [AdminController::class, 'editPlan'])->name('plans.edit');
    Route::put('/plans/{plan}', [AdminController::class, 'updatePlan'])->name('plans.update');

    // Coupons
    Route::get('/coupons', [AdminController::class, 'coupons'])->name('coupons');
    Route::get('/coupons/create', [AdminController::class, 'createCoupon'])->name('coupons.create');
    Route::post('/coupons', [AdminController::class, 'storeCoupon'])->name('coupons.store');
    Route::delete('/coupons/{coupon}', [AdminController::class, 'deleteCoupon'])->name('coupons.delete');

    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // Logs
    Route::get('/logs', [AdminController::class, 'logs'])->name('logs');

    // Earnings
    Route::get('/earnings', [AdminController::class, 'earnings'])->name('earnings');
});

/*
|--------------------------------------------------------------------------
| Webhook Routes (no CSRF)
|--------------------------------------------------------------------------
*/

Route::post('/webhooks/stripe', [PaymentController::class, 'stripeWebhook'])->name('webhooks.stripe');
