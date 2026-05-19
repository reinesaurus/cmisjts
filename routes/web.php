<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Internal\DashboardController;
use App\Http\Controllers\Internal\UserController;
use App\Http\Controllers\Internal\CustomerController;
use App\Http\Controllers\Internal\TransactionController;
use App\Http\Controllers\Internal\RewardController;
use App\Http\Controllers\Internal\RewardChangeRequestController;
use App\Http\Controllers\Internal\RedemptionController;
use App\Http\Controllers\Internal\NotificationController;
use App\Http\Controllers\Internal\ExportController;

use App\Http\Controllers\Customer\CustomerHomeController;
use App\Http\Controllers\Customer\CustomerTransactionController;
use App\Http\Controllers\Customer\CustomerRewardController;
use App\Http\Controllers\Customer\CustomerNotificationController;
use App\Http\Controllers\Customer\CustomerProfileController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])
    ->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');
/*
|--------------------------------------------------------------------------
| INTERNAL FRONT
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('internal')
    ->name('internal.')
    ->group(function () {
        //dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/export/{type}/csv', [ExportController::class, 'csv'])
            ->name('export.csv');

        //notifikasi
        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::get('/notifications/{key}/open', [NotificationController::class, 'open'])
            ->name('notifications.open');

        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.mark-all-read');

        Route::delete('/notifications', [NotificationController::class, 'destroyAll'])
            ->name('notifications.destroy-all');

        Route::delete('/notifications/{key}', [NotificationController::class, 'destroy'])
            ->name('notifications.destroy');

        //users
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::get('/users/{id}', [UserController::class, 'show'])
            ->name('users.show');

        Route::get('/users/{id}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{id}', [UserController::class, 'update'])
            ->name('users.update');

        Route::get('/users/{id}/change-password', [UserController::class, 'changePassword'])
            ->name('users.change-password');

        Route::patch('/users/{id}/update-password', [UserController::class, 'updatePassword'])
            ->name('users.update-password');

        Route::patch('/users/{id}/archive', [UserController::class, 'archive'])
            ->name('users.archive');

        Route::patch('/users/{id}/restore', [UserController::class, 'restore'])
            ->name('users.restore');

        //customers
        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/create', [CustomerController::class, 'create'])
            ->name('customers.create');

        Route::post('/customers', [CustomerController::class, 'store'])
            ->name('customers.store');

        Route::get('/customers/{id}', [CustomerController::class, 'show'])
            ->name('customers.show');

        Route::get('/customers/{id}/edit', [CustomerController::class, 'edit'])
            ->name('customers.edit');

        Route::put('/customers/{id}', [CustomerController::class, 'update'])
            ->name('customers.update');

        Route::patch('/customers/{id}/archive', [CustomerController::class, 'archive'])
            ->name('customers.archive');

        Route::patch('/customers/{id}/restore', [CustomerController::class, 'restore'])
            ->name('customers.restore');

        //transaksi
        Route::get('/transactions', [TransactionController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/create', [TransactionController::class, 'create'])
            ->name('transactions.create');

        Route::post('/transactions', [TransactionController::class, 'store'])
            ->name('transactions.store');

        Route::get('/transactions/{id}', [TransactionController::class, 'show'])
            ->name('transactions.show');

        Route::patch('/transactions/{id}/archive', [TransactionController::class, 'archive'])
            ->name('transactions.archive');

        Route::patch('/transactions/{id}/restore', [TransactionController::class, 'restore'])
            ->name('transactions.restore');

        //rewards
        Route::get('/rewards', [RewardController::class, 'index'])
            ->name('rewards.index');

        Route::get('/rewards/{id}', [RewardController::class, 'show'])
            ->name('rewards.show');

        //reward usulan
        Route::get('/reward-change-requests', [RewardChangeRequestController::class, 'index'])
            ->name('reward-change-requests.index');

        Route::get('/reward-change-requests/create', [RewardChangeRequestController::class, 'create'])
            ->name('reward-change-requests.create');

        Route::post('/reward-change-requests', [RewardChangeRequestController::class, 'store'])
            ->name('reward-change-requests.store');

        Route::get('/reward-change-requests/{id}', [RewardChangeRequestController::class, 'show'])
            ->name('reward-change-requests.show');

        Route::post('/reward-change-requests/{id}/approve', [RewardChangeRequestController::class, 'approve'])
            ->name('reward-change-requests.approve');

        Route::post('/reward-change-requests/{id}/reject', [RewardChangeRequestController::class, 'reject'])
            ->name('reward-change-requests.reject');

        //redeem
        Route::get('/redemption', [RedemptionController::class, 'index'])
            ->name('redemption.index');

        Route::get('/redemption/history', [RedemptionController::class, 'history'])
            ->name('redemption.history');

        Route::get('/redemption/{id}', [RedemptionController::class, 'show'])
            ->name('redemption.show');

        Route::post('/redemption/{id}/approve', [RedemptionController::class, 'approve'])
            ->name('redemption.approve');

        Route::post('/redemption/{id}/reject', [RedemptionController::class, 'reject'])
            ->name('redemption.reject');
    });

/*
|--------------------------------------------------------------------------
| CUSTOMER FRONT
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/home', [CustomerHomeController::class, 'index'])
            ->name('home');

        Route::get('/notifications', [CustomerNotificationController::class, 'index'])
            ->name('notifications.index');

        Route::get('/notifications/{key}/open', [CustomerNotificationController::class, 'open'])
            ->name('notifications.open');

        Route::post('/notifications/mark-all-read', [CustomerNotificationController::class, 'markAllAsRead'])
            ->name('notifications.mark-all-read');

        Route::delete('/notifications', [CustomerNotificationController::class, 'destroyAll'])
            ->name('notifications.destroy-all');

        Route::delete('/notifications/{key}', [CustomerNotificationController::class, 'destroy'])
            ->name('notifications.destroy');

        Route::get('/transactions', [CustomerTransactionController::class, 'index'])
            ->name('transactions.index');

        Route::get('/transactions/redeem/{id}', [CustomerTransactionController::class, 'showRedeem'])
            ->name('transactions.redeem.show');

        Route::get('/transactions/{id}', [CustomerTransactionController::class, 'show'])
            ->name('transactions.show');

        Route::get('/rewards', [CustomerRewardController::class, 'index'])
            ->name('rewards.index');

        Route::get('/rewards/{id}', [CustomerRewardController::class, 'show'])
            ->name('rewards.show');

        Route::post('/rewards/{id}/redeem', [CustomerRewardController::class, 'redeem'])
            ->name('rewards.redeem');

        Route::get('/profile', [CustomerProfileController::class, 'show'])
            ->name('profile.show');

        Route::get('/profile/edit', [CustomerProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [CustomerProfileController::class, 'update'])
            ->name('profile.update');

        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
