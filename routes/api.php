<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\MessageController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//Tickets
Route::apiResource('tickets', TicketController::class);

//Mensajes
Route::apiResource('messages', MessageController::class);

//Actualizar estado
Route::patch('tickets/{ticket}/status', [TicketController::class, 'updateStatus']);