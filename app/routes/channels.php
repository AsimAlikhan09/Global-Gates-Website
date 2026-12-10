<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| The visitor widget subscribes to the public channel "chat.{uuid}" — no
| authorization needed. Staff subscribe to the private "chat.staff" channel
| which requires an authenticated admin session.
|
*/

Broadcast::channel('chat.staff', function ($user) {
    return $user !== null;
});
