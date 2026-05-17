<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['monitor_id', 'status_code', 'response_time_ms', 'is_up', 'checked_at'])]
class CheckResult extends Model
{
    /** This table uses checked_at instead of created_at/updated_at. */
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'is_up'            => 'boolean',
            'status_code'      => 'integer',
            'response_time_ms' => 'integer',
            'checked_at'       => 'datetime',
        ];
    }

    public function monitor(): BelongsTo
    {
        return $this->belongsTo(Monitor::class);
    }
}
