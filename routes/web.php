<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MissionController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('missions.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Mission routes
    Route::resource('missions', MissionController::class);
    
    // Application routes
    Route::get('applications/my-applications', [ApplicationController::class, 'myApplications'])->name('applications.my');
    Route::get('missions/{mission}/applications', [ApplicationController::class, 'missionApplications'])->name('applications.mission');
    Route::get('missions/{mission}/apply', [ApplicationController::class, 'create'])->name('applications.create');
    Route::post('missions/{mission}/apply', [ApplicationController::class, 'store'])->name('applications.store');

    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('users', [AdminController::class, 'users'])->name('users');
        Route::get('users/{user}/edit-role', [AdminController::class, 'editUserRole'])->name('users.edit-role');
        Route::put('users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.update-role');
    });
});

require __DIR__.'/auth.php';
