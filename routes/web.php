<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// Home page
Route::view('/', 'home')->name('home');
Route::get('/', function () {
    return view('home');
})->name('home');

// Recipes resource + restore route
Route::get('/', [RecipeController::class, 'home'])->name('home');
Route::post('/recipes/{id}/restore', [RecipeController::class, 'restore'])->name('recipes.restore');
Route::resource('recipes', App\Http\Controllers\RecipeController::class);

