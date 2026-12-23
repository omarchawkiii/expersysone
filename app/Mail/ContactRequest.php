<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactRequest extends Mailable
{
    public function __construct(public ContactMessage $contact) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            // Replying goes straight to the visitor.
            replyTo: [new Address($this->contact->email, $this->contact->name)],
            subject: "[{$this->contact->type}] {$this->contact->name}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact-request');
    }
}
