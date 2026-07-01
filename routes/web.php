<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LifetimeTireController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Generic page routes (managed by PageController)
    $pages = ['tire-data','tire-history','inventory','vehicle','maintenance','reports'];
    foreach ($pages as $p) {
        Route::get("/$p", [PageController::class, 'show'])->defaults('page', $p)->name($p);
        Route::post("/$p", [PageController::class, 'store'])->defaults('page', $p)->name($p.'.store');
    }

    // Lifetime tires resource routes
    Route::resource('lifetime-tires', LifetimeTireController::class)->only(['index','store','update','destroy']);
});

require __DIR__.'/auth.php';
