<?php


use App\Controllers\AdminController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Controllers\LoginController;
use App\Controllers\MovieController;
use App\Controllers\RegisterController;
use App\Controllers\ReviewController;
use App\Kernel\Router\Route;

return [
    Route::get(
        uri: '/kinopoisk-lite',
        action: [HomeController::class, 'index']
    ),

    Route::get(
        uri: '/kinopoisk-lite/',
        action: [HomeController::class, 'index']
    ),

    Route::get(
        uri: '/kinopoisk-lite/register',
        action: [RegisterController::class, 'index']
    ),

    Route::post(
        uri: '/kinopoisk-lite/register',
        action: [RegisterController::class, 'register']
    ),

    Route::get(
        uri: '/kinopoisk-lite/login',
        action: [LoginController::class, 'index']
    ),

    Route::post(
        uri: '/kinopoisk-lite/login',
        action: [LoginController::class, 'login']
    ),

    Route::post(
        uri: '/kinopoisk-lite/logout',
        action: [LoginController::class, 'logout']
    ),

    Route::get(
        uri: '/kinopoisk-lite/admin',
        action: [AdminController::class, 'index']
    ),

    Route::get(
        uri: '/kinopoisk-lite/admin/categories/add',
        action: [CategoryController::class, 'create']
    ),

    Route::post(
        uri: '/kinopoisk-lite/admin/categories/add',
        action: [CategoryController::class, 'store']
    ),

    Route::post(
        uri: '/kinopoisk-lite/admin/categories/destroy',
        action: [CategoryController::class, 'destroy']
    ),

    Route::get(
        uri: '/kinopoisk-lite/admin/categories/update',
        action: [CategoryController::class, 'edit']
    ),

    Route::post(
        uri: '/kinopoisk-lite/admin/categories/update',
        action: [CategoryController::class, 'update']
    ),

    Route::get(
        uri: '/kinopoisk-lite/admin/movies/add',
        action: [MovieController::class, 'create']
    ),

    Route::post(
        uri: '/kinopoisk-lite/admin/movies/add',
        action: [MovieController::class, 'store']
    ),

    Route::post(
        uri: '/kinopoisk-lite/admin/movies/destroy',
        action: [MovieController::class, 'destroy']
    ),

    Route::get(
        uri: '/kinopoisk-lite/admin/movies/update',
        action: [MovieController::class, 'edit']
    ),

    Route::post(
        uri: '/kinopoisk-lite/admin/movies/update',
        action: [MovieController::class, 'update']
    ),

    Route::get(
        uri: '/kinopoisk-lite/movie',
        action: [MovieController::class, 'show']
    ),

    Route::post(
        uri: '/kinopoisk-lite/reviews/add',
        action: [ReviewController::class, 'store']
    ),

    Route::get(
        uri:  '/kinopoisk-lite/categories',
        action: [CategoryController::class, 'index']
    ),
];