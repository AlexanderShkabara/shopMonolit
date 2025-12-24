<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::patch('transactions/{transaction}/status-external-failed', [\App\Http\Controllers\Main\Transaction\TransactionController::class, 'updateStatusExternalFailed']);
Route::patch('transactions/{transaction}/status-success', [\App\Http\Controllers\Main\Transaction\TransactionController::class, 'updateStatusSuccess']);

