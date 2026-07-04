<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard: sends student/faculty to the right place after login
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isFaculty()) {
        return redirect()->route('faculty.dashboard');
    }

    return redirect()->route('achievements.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Student routes
Route::middleware(['auth', 'role:student'])
    ->prefix('achievements')
    ->name('achievements.')
    ->group(function () {
        Route::get('/', [AchievementController::class, 'index'])->name('index');
        Route::get('/create', [AchievementController::class, 'create'])->name('create');
        Route::post('/', [AchievementController::class, 'store'])->name('store');
    });

// Faculty routes
Route::middleware(['auth', 'role:faculty'])
    ->prefix('faculty')
    ->name('faculty.')
    ->group(function () {
        Route::get('/dashboard', [FacultyController::class, 'dashboard'])->name('dashboard');
        Route::get('/achievements/{achievement}', [FacultyController::class, 'show'])->name('show');
        Route::post('/achievements/{achievement}/review', [FacultyController::class, 'review'])->name('review');
    });

require __DIR__.'/auth.php';