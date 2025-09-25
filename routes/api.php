<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\raplicateController;
use App\Http\Controllers\Api\WebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//  christmas decoration 
Route::post('/christmas-decoration', [raplicateController::class, 'christmasDecoration']);

//  add santa hat
Route::post('/santa-style', [raplicateController::class, 'santaStyle']);

//  cartoonify
Route::post('/cartoonify', [raplicateController::class, 'cartoonify']);

//  get status
Route::post('/get-status', [raplicateController::class, 'getstatus']);

//  update webhook
Route::post('/get-update-webhook', [WebhookController::class, 'getUpdateWebhook'])->name('get-update-webhook');

//  sound 
Route::get('/get-sound', [raplicateController::class, 'getSound']);

// video
Route::get('/get-video', [raplicateController::class, 'getVideo']);
