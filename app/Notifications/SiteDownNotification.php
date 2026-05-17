<?php

namespace App\Notifications;

use App\Models\Monitor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SiteDownNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Monitor $monitor) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('[Uptime Monitor] ALERT: ' . $this->monitor->url . ' is DOWN')
            ->greeting('Alert!')
            ->line('Your monitored site is down:')
            ->line($this->monitor->url)
            ->line('Status Code: ' . $this->monitor->latestCheckResult?->status_code)
            ->line('Last checked: ' . $this->monitor->last_checked_at?->diffForHumans());
    }
}
