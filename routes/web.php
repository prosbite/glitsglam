<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TagTypeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    // Redirect to dashboard if authenticated, otherwise to login
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return Inertia::render('Admin/Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/rentals', function () {
    return Inertia::render('Admin/Rentals');
})->middleware(['auth', 'verified'])->name('rentals');

Route::get('/rentals/new', function () {
    return Inertia::render('Admin/NewRental');
})->middleware(['auth', 'verified'])->name('rentals.create');

Route::get('/inventory', function () {
    return Inertia::render('Admin/Inventory');
})->middleware(['auth', 'verified'])->name('inventory');

Route::get('/inventory/add', function () {
    return Inertia::render('Admin/AddProduct');
})->middleware(['auth', 'verified'])->name('inventory.add');

Route::get('/categories', function () {
    return Inertia::render('Admin/Categories');
})->middleware(['auth', 'verified'])->name('categories');

Route::get('/tags', function () {
    return Inertia::render('Admin/Tags');
})->middleware(['auth', 'verified'])->name('tags');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// API Routes for Tags
Route::middleware('auth')->group(function () {
    Route::get('/api/tags', [TagController::class, 'index']);
    Route::post('/api/tags', [TagController::class, 'store']);
    Route::put('/api/tags/{tag}', [TagController::class, 'update']);
    Route::delete('/api/tags/{tag}', [TagController::class, 'destroy']);

    Route::get('/api/tag-types', [TagTypeController::class, 'index']);
    Route::post('/api/tag-types', [TagTypeController::class, 'store']);
});

// API Routes for Categories
Route::middleware('auth')->group(function () {
    Route::get('/api/categories', [CategoryController::class, 'index']);
    Route::post('/api/categories', [CategoryController::class, 'store']);
    Route::get('/api/categories/{category}', [CategoryController::class, 'show']);
    Route::put('/api/categories/{category}', [CategoryController::class, 'update']);
    Route::delete('/api/categories/{category}', [CategoryController::class, 'destroy']);
});

// API Routes for Products/Inventory
Route::middleware('auth')->group(function () {
    Route::get('/api/products', [ProductController::class, 'index']);
    Route::post('/api/products', [ProductController::class, 'store']);
    Route::get('/api/products/{product}', [ProductController::class, 'show']);
    Route::patch('/api/products/{product}/status', [ProductController::class, 'updateStatus']);
    Route::delete('/api/products/{product}', [ProductController::class, 'destroy']);
});

// API Routes for Customers
Route::middleware('auth')->group(function () {
    Route::get('/api/customers', [CustomerController::class, 'index']);
    Route::post('/api/customers', [CustomerController::class, 'store']);
    Route::get('/api/customers/{customer}', [CustomerController::class, 'show']);
    Route::put('/api/customers/{customer}', [CustomerController::class, 'update']);
    Route::delete('/api/customers/{customer}', [CustomerController::class, 'destroy']);

    // Draft Rentals
    Route::get('/api/draft-rentals', [\App\Http\Controllers\DraftRentalController::class, 'index']);
    Route::get('/api/draft-rentals/{draft}', [\App\Http\Controllers\DraftRentalController::class, 'show']);
    Route::patch('/api/draft-rentals/{draft}/confirm-pickup', [\App\Http\Controllers\DraftRentalController::class, 'confirmPickup']);
    Route::patch('/api/draft-rentals/{draft}/confirm-return', [\App\Http\Controllers\DraftRentalController::class, 'confirmReturn']);
    Route::post('/api/draft-rentals', [\App\Http\Controllers\DraftRentalController::class, 'store'])->name('api.draft-rentals.store');
});

// Draft rental detail page (Inertia)
Route::get('/rentals/drafts/{draft}', function ($draft) {
    return Inertia::render('Admin/DraftRentalShow', ['draftId' => $draft]);
})->middleware(['auth', 'verified'])->name('rentals.drafts.show');

require __DIR__.'/auth.php';
