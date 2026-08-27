<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\LogRequestLifecycle;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckApiKey;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/secure-data', function () {
    return response()->json(['data' => 'Sensitive million-user analytics']);
})->middleware(CheckApiKey::class);

Route::get('/users', [UserController::class, 'index'])->middleware(LogRequestLifecycle::class);

Route::get('/checkout', [UserController::class, 'checkout']);

// 1. Named Route
Route::get('/dashboard', function () {
    return "User Dashboard";
})->name('user.dashboard');

// 2. Route Group (Prefix + Middleware)
Route::prefix('admin')->middleware(['auth'])->group(function () {
    
    // URL: /admin/analytics
    Route::get('/analytics', function () {
        return "Admin Analytics Page";
    })->name('admin.analytics');

    Route::get('/roles', function () {
        return "Admin permissions Page";
    })->name('admin.analytics');

});

// 3. Explicit Route Model Binding

// URL: /users/5 (Laravel background mein ID 5 ka User model find kar k pass karega)

Route::get('/users/{user}', function (\App\Models\User $user) {
    return response()->json([
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email
    ]);
})->name('users.show');

// 4. Resource Route (Generates index, create, store, show, edit, update, destroy)

Route::resource('products', ProductController::class);

// run this command to see all the routes: php artisan route:list
Route::get('/eloquent-demo', [ProductController::class, 'runEloquentDemo']);