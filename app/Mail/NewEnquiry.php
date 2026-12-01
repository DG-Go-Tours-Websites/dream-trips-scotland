<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewEnquiry extends Mailable
{
    public function __construct(public Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        $about = $this->enquiry->package_name ?: $this->enquiry->form_name;

        return new Envelope(
            subject: "New enquiry: {$this->enquiry->fullName()} ({$about})",
            replyTo: [new Address($this->enquiry->email, $this->enquiry->fullName())],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-enquiry');
    }
}
