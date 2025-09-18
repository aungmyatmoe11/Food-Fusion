<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CulinaryResourcesController;
use App\Http\Controllers\EducationalResourcesController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication routes
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Static pages
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes');
Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');
Route::get('/community', [CommunityController::class, 'index'])->name('community');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/culinary-resources', [CulinaryResourcesController::class, 'index'])->name('culinary-resources');
Route::get('/educational-resources', [EducationalResourcesController::class, 'index'])->name('educational-resources');

// Privacy and Cookie pages
Route::get('/privacy', function () {
    return inertia('PrivacyPage');
})->name('privacy');

Route::get('/cookies', function () {
    return inertia('CookiePage');
})->name('cookies');
