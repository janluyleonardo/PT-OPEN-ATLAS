<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/ping', function () {
    return response()->json(['message' => 'Pong!']);
});

Route::get('/users/{user}/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::get('/projects/{project}/users', [TaskController::class, 'showProjectUsers']);
