<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\MessageController;

Route::get('/', function () {
	return view('welcome');
});

Route::prefix('api')->group(function () {
	Route::get('/rooms', [RoomController::class, 'index']);
	Route::post('/rooms', [RoomController::class, 'store']);
	Route::get('/rooms/{room}', [RoomController::class, 'show']);
	Route::put('/rooms/{room}', [RoomController::class, 'update']);
	Route::delete('/rooms/{room}', [RoomController::class, 'destroy']);

	Route::get('/rooms/{room}/queue', [QueueController::class, 'index']);
	Route::post('/rooms/{room}/queue', [QueueController::class, 'store']);
	Route::put('/rooms/{room}/queue/{queueItem}', [QueueController::class, 'update']);
	Route::delete('/rooms/{room}/queue/{queueItem}', [QueueController::class, 'destroy']);

	Route::get('/rooms/{room}/messages', [MessageController::class, 'index']);
	Route::post('/rooms/{room}/messages', [MessageController::class, 'store']);
});
