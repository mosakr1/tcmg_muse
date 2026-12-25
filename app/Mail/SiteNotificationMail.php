<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Plain-text notification for public site form submissions (booking, business, simulator, signup, site forms). */
class SiteNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  string[]  $lines
     */
    public function __construct(
        public string $subjectLine,
        public array $lines,
        public ?string $replyToEmail = null,
        public ?string $replyToName = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
            replyTo: $this->replyToEmail
                ? [new Address($this->replyToEmail, $this->replyToName ?: '')]
                : [],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'emails.site-notification');
    }
}
