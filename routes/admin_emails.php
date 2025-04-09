<?php

use App\Http\Controllers\MailController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('preview/{emailName}', [MailController::class, 'previewEmail'])->name('preview.email');
Route::get('send/invitation', [MailController::class, 'testEmail'])->name('invitation.email');

Route::group(['prefix' => '/send-emails'],
    function () {
        Route::get('/show', [MailController::class, 'showEmailForm'])->name('show.emails.form');
        Route::post('/', [MailController::class, 'sendEmail'])->name('emails.send');
    }
);

Route::group(['prefix' => '/emails'],
    function () {
        Route::get('/', [MailController::class, 'adminEmailsIndex'])->name('admin.emails.index');
        Route::group(['prefix' => '/invitations'],
            function () {
                Route::get('/create', [NotificationController::class, 'createMembershipInvitation'])->name('membership_invitation.create');
                Route::post('/', [NotificationController::class, 'storeMembershipInvitation'])->name('membership_invitation.store');
            }
        );
    }
);
