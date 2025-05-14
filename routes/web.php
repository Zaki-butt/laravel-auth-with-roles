<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Admin routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin-panel', [AdminController::class, 'index'])->name('admin-panel');
        //Route::get('/admin/users', [AdminController::class, 'manageUsers'])->name('manage-users');
    });

    // User routes
    Route::middleware('role:user')->group(function () {
         Route::get('/user-panel', [UserController::class, 'index'])->name('user-panel');
        //Route::get('/my-tasks', [UserController::class, 'myTasks'])->name('user-tasks');
    });

    // // Admin-only routes
    // Route::middleware('role:admin')->group(function () {
    //     Route::get('/admin-panel', function () {
    //         return 'This is the admin panel';
    //     });
    // });

    // // User-only routes
    // Route::middleware('role:user')->group(function () {
    //     Route::get('/user-panel', function () {
    //         return 'This is the user panel';
    //     });
    // });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
