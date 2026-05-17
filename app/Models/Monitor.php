<?php

namespace App\Models;

use App\Enums\MonitorStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'url', 'check_interval', 'threshold', 'status', 'last_checked_at', 'consecutive_failures'])]
class Monitor extends Model
{
    protected $attributes = [
        'status'               => 'pending',
        'check_interval'       => 5,
        'threshold'            => 3,
        'consecutive_failures' => 0,
    ];

    protected function casts(): array
    {
        return [
            'status'               => MonitorStatus::class,
            'last_checked_at'      => 'datetime',
            'check_interval'       => 'integer',
            'threshold'            => 'integer',
            'consecutive_failures' => 'integer',
        ];
    }

    public function checkResults(): HasMany
    {
        return $this->hasMany(CheckResult::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Returns uptime percentage (0–100) or null if no checks have been performed.
     * Prefers pre-loaded aggregate counts from withCount() to avoid N+1 queries.
     */
    public function uptimePercentage(): ?float
    {
        if (isset($this->attributes['total_checks'])) {
            $total = (int) $this->attributes['total_checks'];

            return $total > 0
                ? round((float) $this->attributes['up_checks_count'] / $total * 100, 2)
                : null;
        }

        // Fallback for single-resource context (e.g. after store)
        $total = $this->checkResults()->count();

        return $total > 0
            ? round($this->checkResults()->where('is_up', true)->count() / $total * 100, 2)
            : null;
    }
}
