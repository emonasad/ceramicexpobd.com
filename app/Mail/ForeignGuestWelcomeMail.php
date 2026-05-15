<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForeignGuestWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $guest;

    public function __construct($guest)
    {
        $this->guest = $guest;
    }

    public function build()
    {
        return $this->subject('Welcome to the Ceramic Expo Bangladesh 2025!')
                    ->view('emails.foreign_welcome');
    }
}
