<?php

namespace App\Services;

use App\Enums\MonitorStatus;
use App\Mail\SiteDownMail;
use App\Mail\SiteUpMail;
use App\Models\CheckResult;
use App\Models\Monitor;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MonitorCheckService
{
    public function check(Monitor $monitor): CheckResult
    {
        [$statusCode, $responseTimeMs, $isUp] = $this->performRequest($monitor->url);

        $result = CheckResult::create([
            'monitor_id'       => $monitor->id,
            'status_code'      => $statusCode,
            'response_time_ms' => $responseTimeMs,
            'is_up'            => $isUp,
            'checked_at'       => Carbon::now(),
        ]);

        $this->updateMonitorState($monitor, $isUp);

        return $result;
    }

    /**
     * @return array{int, int|null, bool}  [statusCode, responseTimeMs, isUp]
     */
    private function performRequest(string $url): array
    {
        $start = microtime(true);

        try {
            $response     = Http::timeout(30)->connectTimeout(10)->get($url);
            $responseTime = (int) round((microtime(true) - $start) * 1000);
            $statusCode   = $response->status();
            $isUp         = $statusCode >= 200 && $statusCode < 400;

            return [$statusCode, $responseTime, $isUp];
        } catch (ConnectionException) {
            return [0, null, false];
        }
    }

    private function updateMonitorState(Monitor $monitor, bool $isUp): void
    {
        $previousStatus = $monitor->status;

        if ($isUp) {
            $monitor->update([
                'status'               => MonitorStatus::Up,
                'last_checked_at'      => Carbon::now(),
                'consecutive_failures' => 0,
            ]);

            if ($previousStatus === MonitorStatus::Down) {
                $this->sendNotification($monitor, new SiteUpMail($monitor));
            }

            return;
        }

        $failures        = $monitor->consecutive_failures + 1;
        $reachedThreshold = $failures >= $monitor->threshold;

        $monitor->update([
            'consecutive_failures' => $failures,
            'last_checked_at'      => Carbon::now(),
            'status'               => $reachedThreshold ? MonitorStatus::Down : $monitor->status,
        ]);

        if ($reachedThreshold && $previousStatus !== MonitorStatus::Down) {
            $this->sendNotification($monitor, new SiteDownMail($monitor));
        }
    }

    private function sendNotification(Monitor $monitor, object $mailable): void
    {
        $email = $monitor->user?->email ?? config('uptime.notification_email');

        if (blank($email)) {
            Log::warning('Uptime monitor: no recipient email configured for alert — skipping alert.');
            return;
        }

        Mail::to($email)->send($mailable);
    }
}
