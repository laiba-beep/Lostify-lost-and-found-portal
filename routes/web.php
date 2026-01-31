<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PublicItemController;
use App\Http\Controllers\Admin\ItemApprovalController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicItemController::class, 'home'])->name('home');

Route::get('/items', [PublicItemController::class, 'index'])
    ->name('items.index');

Route::get('/items/{item}', [PublicItemController::class, 'show'])
    ->whereNumber('item')
    ->name('items.show');


Route::view('/safety-tips', 'public.safety')->name('safety');
Route::view('/about-us', 'public.about')->name('about');
Route::view('/contact-us', 'public.contact')->name('contact');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // User Dashboard
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Report Item
    Route::get('/items/create', [ItemController::class, 'create'])
        ->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])
        ->name('items.store');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        // Items
        Route::get('/items/pending', [ItemApprovalController::class, 'pending'])
            ->name('admin.items.pending');

        Route::get('/items/approved', [ItemApprovalController::class, 'approved'])
            ->name('admin.items.approved');

        Route::get('/items/matches', [ItemApprovalController::class, 'matches'])
            ->name('admin.items.matches');

        Route::post('/items/{item}/approve', [ItemApprovalController::class, 'approve'])
            ->name('admin.items.approve');

        Route::delete('/items/{item}', [ItemApprovalController::class, 'destroy'])
            ->name('admin.items.destroy');
    });

require __DIR__.'/auth.php';
