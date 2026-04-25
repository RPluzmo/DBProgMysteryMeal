<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RecipeController as AdminRecipeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\CustomRecipeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GameScoreController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::get('/leaderboard', LeaderboardController::class)->name('leaderboard');
Route::get('/uploads/{path}', [CustomRecipeController::class, 'image'])
    ->where('path', '.*')
    ->name('uploads.show');

Route::post('/recipes/search', [RecipeController::class, 'search'])->name('recipes.search');
Route::post('/game-scores', [GameScoreController::class, 'store'])->name('game-scores.store');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'store'])->name('logout');
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::post('/custom-recipes', [CustomRecipeController::class, 'store'])->name('custom-recipes.store');
    Route::get('/my-recipes/{customRecipe}/edit', [CustomRecipeController::class, 'edit'])->name('custom-recipes.edit');
    Route::put('/my-recipes/{customRecipe}', [CustomRecipeController::class, 'update'])->name('custom-recipes.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/roles', [AdminRoleController::class, 'index'])->name('roles.index');
    Route::put('/roles/{user}', [AdminRoleController::class, 'update'])->name('roles.update');
    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::resource('recipes', AdminRecipeController::class)->except(['show']);
});
