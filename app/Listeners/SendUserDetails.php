<?php

namespace App\Listeners;

use App\Events\InviteUser;
use App\Mail\InviteUser as AppInviteUser;
use App\Mail\InviteUserMail;
use App\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendUserDetails
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  InviteUser  $event
     * @return void
     */
    public function handle(InviteUser $event)
    {
        // dd($event->user);
        Mail::to($event->user->email)->send(new InviteUserMail($event->user));
    }
}
