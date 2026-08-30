<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/chat', function () {
    return view('chat');
});

use App\Http\Controllers\ChatController;
use Illuminate\Http\Request;

Route::post('/api/chat', [ChatController::class, 'sendMessage'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);