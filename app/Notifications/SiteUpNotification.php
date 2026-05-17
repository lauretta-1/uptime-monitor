<?php

namespace App\Notifications;

use App\Models\Monitor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SiteUpNotification extends Notification implements ShouldQueue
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
            ->subject('[Uptime Monitor] RESOLVED: ' . $this->monitor->url . ' is back UP')
            ->greeting('Recovery!')
            ->line('Your monitored site is back online:')
            ->line($this->monitor->url)
            ->line('Status Code: ' . $this->monitor->latestCheckResult?->status_code)
            ->line('Last checked: ' . $this->monitor->last_checked_at?->diffForHumans());
    }
}
