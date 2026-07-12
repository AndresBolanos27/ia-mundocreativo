<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsappController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/whatsapp/create-instance', [WhatsappController::class, 'createInstance']);
Route::get('/whatsapp/connection-state', [WhatsappController::class, 'connectionState']);
Route::post('/whatsapp/set-webhook', [WhatsappController::class, 'setWebhook']);
Route::get('/whatsapp/webhook-state', [WhatsappController::class, 'webhookState']);
Route::get('/whatsapp/get-config', [WhatsappController::class, 'getConfig']);
Route::post('/whatsapp/save-config', [WhatsappController::class, 'saveConfig']);

use App\Http\Controllers\ServiceController;
Route::get('/whatsapp/services', [ServiceController::class, 'index']);
Route::post('/whatsapp/services', [ServiceController::class, 'store']);
Route::delete('/whatsapp/services/{id}', [ServiceController::class, 'destroy']);
