<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BookingMail extends Mailable
{
    public function __construct(public array $booking, public array $travel)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Conferma prenotazione viaggio',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.booking',
        );
    }
}