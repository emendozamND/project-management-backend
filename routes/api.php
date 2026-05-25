<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TestController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('/test',[ TestController::class, 'index']);
Route::apiResource('projects',ProjectController::class);
Route::apiResource('tasks',TaskController::class);

Route::post ('/register', [AuthController::class, 'register']); //Register API
Route::post ('/login', [AuthController::class, 'login']); //Login API
Route::post ('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum'); //Logout API
