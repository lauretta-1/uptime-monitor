<?php

namespace App\Jobs;

use App\Models\Monitor;
use App\Services\MonitorCheckService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckMonitorJob implements ShouldQueue
{
    use Queueable;

    /** Maximum number of attempts before the job is marked failed. */
    public int $tries = 1;

    /** Seconds before the job is considered timed out. */
    public int $timeout = 90;

    public function __construct(public readonly Monitor $monitor) {}

    public function handle(MonitorCheckService $service): void
    {
        $service->check($this->monitor);
    }
}
