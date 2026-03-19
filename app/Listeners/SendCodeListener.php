<?php

namespace App\Listeners;

use App\Events\VerifyUserEvent;
use Illuminate\Support\Facades\Mail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendCodeListener implements ShouldQueue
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
    public function handle(VerifyUserEvent $event): void
    {
        Mail::send('emails.verification', [
            'code' => $event->code,
            'user' => $event->user,
           
            
            
        ], function ($message) use ($event) {
            $message->to($event->user->email)
                    ->subject('Verify Your Email Address');
        });
    }
}
