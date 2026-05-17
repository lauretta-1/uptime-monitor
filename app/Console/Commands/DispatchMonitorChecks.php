<?php

namespace App\Console\Commands;

use App\Jobs\CheckMonitorJob;
use App\Models\Monitor;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class DispatchMonitorChecks extends Command
{
    protected $signature   = 'monitors:dispatch';
    protected $description = 'Dispatch check jobs for all monitors that are due for a check';

    public function handle(): void
    {
        $now       = Carbon::now();
        $dispatched = 0;

        Monitor::query()->chunkById(200, function ($monitors) use ($now, &$dispatched) {
            foreach ($monitors as $monitor) {
                if ($this->isDue($monitor, $now)) {
                    CheckMonitorJob::dispatch($monitor);
                    $dispatched++;
                }
            }
        });

        $this->info("Dispatched {$dispatched} monitor check job(s).");
    }

    private function isDue(Monitor $monitor, Carbon $now): bool
    {
        return $monitor->last_checked_at === null
            || $monitor->last_checked_at->copy()->addMinutes($monitor->check_interval)->lte($now);
    }
}
