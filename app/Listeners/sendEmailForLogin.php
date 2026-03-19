<?php

namespace App\Listeners;

use App\Events\Verify2FA;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;


    class sendEmailForLogin implements ShouldQueue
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
    public function handle(Verify2FA $event): void
    {
        Mail::send('emails.ConfirmLogin', [
            'code' => $event->code,
            'user' => $event->user,
            
            
            
        ], function ($message) use ($event) {
            $message->to($event->user->email)
                    ->subject('Confirm login');
        });
    }
}
