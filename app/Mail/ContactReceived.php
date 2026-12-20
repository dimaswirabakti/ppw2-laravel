<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactReceived extends Mailable
{
    public function __construct(public Contact $contact) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pesan baru: '.($this->contact->subject ?: 'tanpa subjek'),
            replyTo: [$this->contact->email],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.contact-received');
    }
}
