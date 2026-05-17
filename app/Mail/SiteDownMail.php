<?php

namespace App\Mail;

use App\Models\Monitor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SiteDownMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Monitor $monitor) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Uptime Monitor] ALERT: ' . $this->monitor->url . ' is DOWN',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.site-down');
    }
}
