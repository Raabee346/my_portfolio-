<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public $contactMessage;

    public function __construct($message)
    {
        $this->contactMessage = $message;
    }

    public function build()
{
    return $this->view('emails.contact-form')
        ->with([
            'name' => $this->contactMessage->name,
            'email' => $this->contactMessage->email,
            'messageContent' => $this->contactMessage->message,
        ]);
}
}
