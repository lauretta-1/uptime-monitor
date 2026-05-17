<?php

namespace App\Mail;

use App\Models\Monitor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SiteUpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Monitor $monitor) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Uptime Monitor] RESOLVED: ' . $this->monitor->url . ' is back UP',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.site-up');
    }
}
