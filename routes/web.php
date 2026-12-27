<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatMessageController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PrivateMessageController;
use App\Http\Middleware\TouchLastSeen;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [GuestController::class, 'create'])->name('home');
    Route::post('join', [GuestController::class, 'store'])->middleware('throttle:10,1')->name('join');
});

Route::middleware(['auth', TouchLastSeen::class])->group(function () {
    Route::get('chat', ChatController::class)->name('chat');
    Route::post('leave', [GuestController::class, 'destroy'])->name('leave');

    Route::controller(PrivateMessageController::class)
        ->prefix('chat/private/{user}')
        ->name('chat.private.')
        ->group(function () {
            Route::get('messages', 'index')->name('index');
            Route::post('message', 'store')->middleware('throttle:60,1')->name('store');
        });

    Route::controller(ChatMessageController::class)
        ->prefix('chat/room/{room}')
        ->name('chat.messages.')
        ->middleware('can:view,room')
        ->group(function () {
            Route::get('messages', 'index')->name('index');
            Route::post('message', 'store')->middleware('throttle:60,1')->name('store');
        });
});
