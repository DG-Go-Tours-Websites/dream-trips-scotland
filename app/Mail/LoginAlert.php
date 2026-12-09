<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sent when an address is blocked for repeated failed admin sign-ins. */
class LoginAlert extends Mailable
{
    use Queueable;

    public function __construct(
        public string $ip,
        public int $attempts,
        public int $windowMinutes,
        public array $emailsTried,
        public ?\DateTimeInterface $blockedUntil,
        public string $unblockUrl,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Admin sign-in blocked: repeated failures from {$this->ip}");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.login-alert');
    }
}
