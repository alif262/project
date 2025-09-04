<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ✅ Dashboard ambil data project count
Route::get('/dashboard', function () {
    $totalProjects = \App\Models\Project::count();
    return view('dashboard', compact('totalProjects'));
})->middleware(['auth', 'verified'])->name('dashboard');

// ✅ Resource project (index, create, store, edit, update, destroy, show)
Route::resource('projects', ProjectController::class)->middleware(['auth']);

// ✅ Route untuk profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

