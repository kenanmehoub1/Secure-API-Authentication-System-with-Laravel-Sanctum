<?php

namespace App\Listeners;

use App\Events\ForgotPassword;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;


     class PasswordRecoveryEmail implements ShouldQueue
{
    use InteractsWithQueue;
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ForgotPassword $event): void
    {
        Mail::send('emails.ResetPassword', [
            'code' => $event->code,
            'user' => $event->user,
            
            
            
        ], function ($message) use ($event) {
            $message->to($event->user->email)
                    ->subject('Reset password');
        });
    }
}
