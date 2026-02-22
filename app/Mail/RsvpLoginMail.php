<?php

namespace App\Mail;

use App\Models\Rsvp;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RsvpLoginMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Rsvp $rsvp,
        public string $token
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Update Your RSVP - ' . $this->rsvp->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.rsvp-login',
            with: [
                'url' => route('rsvp.login.verify', [
                    'event' => $this->rsvp->event->slug,
                    'token' => $this->token
                ]),
                'eventTitle' => $this->rsvp->event->title,
                'name' => $this->rsvp->display_name,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
