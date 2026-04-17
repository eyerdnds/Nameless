<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginMail; // Usamos exactamente el Mailable que ya tienes

class EnviarCorreoLoginListener
{
    public function __construct()
    {
        //
    }

    public function handle(Login $event)
    {
        Mail::to($event->user->email)->send(new LoginMail($event->user));
    }
}