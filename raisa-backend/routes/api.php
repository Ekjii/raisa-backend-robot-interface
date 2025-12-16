<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RobotController;

Route::get('/robot/status', [RobotController::class, 'status']);
Route::post('/robot/move', [RobotController::class, 'move']);
Route::post('/robot/stop', [RobotController::class, 'stop']);
Route::post('/robot/reset', [RobotController::class, 'reset']);
Route::get('/robot/history', [RobotController::class, 'history']);