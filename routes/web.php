<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ChallengeController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\BranchMaintenanceController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomerChallengeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerRewardController;
use App\Http\Controllers\CustomerTransactionController;
use App\Http\Controllers\CustomerBadgeController;
use App\Http\Controllers\CustomerSignatureController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\CustomerLeaderboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BranchManagerDashboardController;

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Authentication pages
Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Customer dashboard
Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])
    ->middleware(['auth', 'role:customer']);
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/challenges', [CustomerChallengeController::class, 'index'])
            ->name('challenges.index');

        Route::post('/challenges/{challenge}/join', [CustomerChallengeController::class, 'join'])
            ->name('challenges.join');
        
        Route::get('/rewards', [CustomerRewardController::class, 'index'])
    ->name('rewards.index');

Route::post('/rewards/{reward}/redeem', [CustomerRewardController::class, 'redeem'])
    ->name('rewards.redeem');

Route::get('/rewards/history', [CustomerRewardController::class, 'history'])
    ->name('rewards.history');

    Route::get('/transactions', [CustomerTransactionController::class, 'index'])
    ->name('transactions.index');

    Route::get('/badges', [CustomerBadgeController::class, 'index'])
    ->name('badges.index');
    Route::get('/signature', [CustomerSignatureController::class, 'index'])
    ->name('signature.index');

Route::post('/signature', [CustomerSignatureController::class, 'store'])
    ->name('signature.store');

    Route::get('/leaderboard', [CustomerLeaderboardController::class, 'index'])
    ->name('leaderboard.index');
    });

// Branch Manager dashboard
Route::get('/branch-manager/dashboard', [BranchManagerDashboardController::class, 'index'])
    ->middleware(['auth', 'role:branch_manager'])
    ->name('branch-manager.dashboard');
Route::middleware(['auth', 'role:branch_manager'])
    ->prefix('branch-manager')
    ->name('branch-manager.')
    ->group(function () {
        Route::get('/maintenance', [BranchMaintenanceController::class, 'index'])
            ->name('maintenance.index');

        Route::get('/maintenance/create', [BranchMaintenanceController::class, 'create'])
            ->name('maintenance.create');

        Route::post('/maintenance', [BranchMaintenanceController::class, 'store'])
            ->name('maintenance.store');

        Route::get('/maintenance/{maintenanceRequest}', [BranchMaintenanceController::class, 'show'])
            ->name('maintenance.show');
    });

// Administrator dashboard
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');
// Administrator Outlet Management
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('outlets', OutletController::class);

        Route::resource('users', AdminUserController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('challenges', ChallengeController::class);
        Route::resource('rewards', RewardController::class);

        
Route::get('/maintenance/archived', [
    MaintenanceRequestController::class, 'archived'
])->name('maintenance.archived');

Route::patch('/maintenance/{id}/restore', [
    MaintenanceRequestController::class, 'restore'
])->name('maintenance.restore');

Route::resource('maintenance', MaintenanceRequestController::class)
    ->parameters(['maintenance' => 'maintenanceRequest'])
    ->only(['index', 'show', 'update', 'destroy']);


        Route::resource('transactions', TransactionController::class)
    ->only(['index', 'create', 'store', 'show']);
        Route::resource('products', ProductController::class);

        Route::get('/reports', [AdminReportController::class, 'index'])
    ->name('reports.index');

        Route::get('/reports/download', [AdminReportController::class, 'download'])
    ->name('reports.download');

       
    });
    