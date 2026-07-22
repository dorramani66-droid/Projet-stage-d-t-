<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $newsletterHtml;
    public string $titreNewsletter;

    public function __construct(string $newsletterHtml, string $titreNewsletter)
    {
        $this->newsletterHtml = $newsletterHtml;
        $this->titreNewsletter = $titreNewsletter;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->titreNewsletter,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter',
        );
    }
}