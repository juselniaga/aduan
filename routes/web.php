<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\IssueController as AdminIssueController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\IssueController as UserIssueController;
use Illuminate\Support\Facades\Route;

// Public landing page.
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', UserDashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/issues', [UserIssueController::class, 'index'])->name('issues.index');
    Route::get('/issues/create', [UserIssueController::class, 'create'])->name('issues.create');
    Route::post('/issues', [UserIssueController::class, 'store'])->name('issues.store');
    Route::get('/issues/{issue}/close', [UserIssueController::class, 'closeForm'])->name('issues.close.form');
    Route::patch('/issues/{issue}/close', [UserIssueController::class, 'close'])->name('issues.close');
    Route::get('/issues/{issue}', [UserIssueController::class, 'show'])->name('issues.show');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/issues', [AdminIssueController::class, 'index'])->name('issues.index');
        Route::get('/issues/{issue}', [AdminIssueController::class, 'show'])->name('issues.show');
        Route::patch('/issues/{issue}/status', [AdminIssueController::class, 'updateStatus'])->name('issues.status');
        Route::patch('/issues/{issue}/assign', [AdminIssueController::class, 'assign'])->name('issues.assign');
        Route::patch('/issues/{issue}/priority', [AdminIssueController::class, 'updatePriority'])->name('issues.priority');
    });
});

// Breeze profile management routes.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
