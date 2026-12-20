<?php

use App\Http\Controllers\Chat\VisitorChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Visitor Live Chat
|--------------------------------------------------------------------------
|
| Public, unauthenticated endpoints used by the chat widget on fully
| page-cached pages (no CSRF token). The conversation is identified by an
| opaque UUID kept in the visitor's localStorage.
|
*/

Route::post('start', [VisitorChatController::class, 'start'])
    ->middleware('throttle:10,1')
    ->name('start');

Route::get('{uuid}/messages', [VisitorChatController::class, 'messages'])
    ->middleware('throttle:60,1')
    ->whereUuid('uuid')
    ->name('messages');

Route::post('{uuid}/messages', [VisitorChatController::class, 'store'])
    ->middleware('throttle:30,1')
    ->whereUuid('uuid')
    ->name('messages.store');
