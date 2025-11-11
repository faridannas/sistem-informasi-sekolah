<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WelcomeController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/hello', function () {
    return response()->json([
        'message' => 'Selamat datang di API Laravel pertamamu!'
    ]);
});

Route::get('/welcome', [WelcomeController::class, 'index']);

Route::get('/halo/{frd}', function ($frd) {
    return response()->json([
        'pesan' => "Halo $frd, selamat belajar Laravel API!"
    ]);
});


Route::get('/users', [UserController::class, 'index']);

Route::get('/users/{id}', [UserController::class, 'show']);

Route::post('/users', [UserController::class, 'store']);

Route::post('/notes', [NoteController::class,'store']);

Route::get('/notes', [NoteController::class,'index']);

Route::get('/notes/{id}', [NoteController::class, 'show']);

Route::put('/notes/{id}', [NoteController::class, 'update']);

Route::delete('/notes/{id}', [NoteController::class, 'destroy']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->get('/profile', function (Request $request) {
    return response()->json([
        'success' => true,
        'data' => $request->user()
    ]);
});

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);



