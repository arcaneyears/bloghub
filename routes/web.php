<?php

use App\Http\Controllers\AuthController;

use App\Http\Controllers\HomeController;

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login',[AuthController::class,'showLoginForm'])->name('loginForm');
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');
Route::get('/register',[AuthController::class,'showRegisterForm'])->name('registerForm');
Route::post('/register',[AuthController::class,'register'])->name('register');

Route::get('/home',[HomeController::class,'home'])->name('home');
Route::get('/profile',[HomeController::class,'profile'])->name('profile');
Route::get('/create',[HomeController::class,'createForm'])->name('createForm');
Route::post('/create',[HomeController::class,'postStore'])->name('postStore');
Route::get('/favorites',[HomeController::class,'favorites'])->name('favorites');
//Route::get('/search',[HomeController::class,'search'])->name('search');


Route::post('/posts/{post}/like', [PostController::class, 'like'])
    ->name('posts.like');

Route::post('/posts/{post}/favorite', [PostController::class, 'save'])
    ->name('posts.favorite');

Route::post('/posts/{post}/comments', [PostController::class, 'store'])
    ->name('comments.store');

Route::get('/posts/{post}', [PostController::class, 'show'])
    ->name('posts.show');






