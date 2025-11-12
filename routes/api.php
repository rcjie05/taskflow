<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/users', [UserController::class, 'index']);

    Route::apiResource('projects', ProjectController::class);
    Route::post('projects/{id}/complete', [ProjectController::class, 'complete']);
    
    Route::apiResource('tasks', TaskController::class);
    Route::post('tasks/{id}/complete', [TaskController::class, 'complete']);
    
    Route::apiResource('proposals', ProposalController::class);
    Route::post('proposals/{id}/approve', [ProposalController::class, 'approve']);
    Route::post('proposals/{id}/reject', [ProposalController::class, 'reject']);
    
    Route::apiResource('messages', MessageController::class);
    
    Route::get('/leaderboard', [LeaderboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
});