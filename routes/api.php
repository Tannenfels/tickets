<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');
Route::post('/tickets', [\App\Http\Controllers\Api\TicketController::class, 'create'])->name('api.ticket.create');
Route::get('/tickets/statistics', [\App\Http\Controllers\Api\TicketController::class, 'statistics'])->name('api.ticket.create');
