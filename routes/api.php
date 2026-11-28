<?php

use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\TechnicianController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::apiResource('tickets', TicketController::class);
Route::apiResource('services', ServiceController::class);
Route::apiResource('technicians', TechnicianController::class);
