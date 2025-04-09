<?php

use App\Http\Controllers\ContactMessageController;
use Illuminate\Support\Facades\Route;

Route::get('/contact', [ContactMessageController::class, 'show'])->name('contact');
Route::get('/contact-message-sent', [ContactMessageController::class, 'showMessageSent'])->name('contact.message.sent');
Route::post('/contact-message', [ContactMessageController::class, 'store'])->name('contact-message.store');
