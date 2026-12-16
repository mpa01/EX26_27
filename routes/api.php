<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Api\CategoryController;

    // Login, register y logout
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthenticatedSessionController::class, 'destroy']);

    // CRUD users: {user} = ID o email, via Route::bind('user') a AppServiceProvider
    // (el nom del paràmetre {user} ha de coincidir amb 'User $user' del controlador)
    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{user}', [UserController::class, 'show']);
        Route::put('/{user}', [UserController::class, 'update']);
        Route::delete('/{user}', [UserController::class, 'destroy']);
    });
    
    

    // CRUD categories: rutes separades per a cada tipus de cerca
    Route::prefix('category')->group(function () {
        Route::get('/', [CategoryController::class, 'index']);
        Route::post('/', [CategoryController::class, 'store']);
        Route::get('/{id}', [CategoryController::class, 'show'])->whereNumber('id');   
        Route::get('/{name}', [CategoryController::class, 'showByName']);
    });

    Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) { 
    return $request->user();
    });
