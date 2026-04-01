<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Application;
use Inertia\Inertia;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ✅ Landing Page (FIXED AUTH ERROR)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return Inertia::render('Welcome', [
        'canLogin'       => Route::has('login'),
        'canRegister'    => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion'     => PHP_VERSION,
    ]);
});

// ✅ Protected Routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard (invokable controller)
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    // API Docs
    Route::get('/api-docs', function () {
        return Inertia::render('ApiDocs');
    })->name('api-docs');

    // Profile Routes
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // Suppliers CRUD
    Route::resource('/suppliers', SupplierController::class);

    // Products CRUD
    Route::resource('/products', ProductController::class);

    // Inventories CRUD (no create/store)
    Route::resource('/inventories', InventoryController::class)
        ->only(['index', 'show', 'edit', 'update', 'destroy']);

    // Restock inventory
    Route::post('/inventories/{inventory}/restock', [InventoryController::class, 'restock'])
        ->name('inventories.restock');
});

// Auth routes (Laravel Breeze / Jetstream)
require __DIR__ . '/auth.php';