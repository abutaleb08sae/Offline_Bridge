<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TabPolicySchedule extends Model
{
    protected $fillable = [
        'starts_at',
        'ends_at',
        'reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function current(): ?self
    {
        return static::query()->latest('id')->first();
    }

    public static function isRelaxedNow(): bool
    {
        $schedule = static::current();
        $now = now(config('app.timezone'));

        return $schedule?->starts_at !== null
            && $schedule->ends_at !== null
            && $schedule->starts_at->lte($now)
            && $schedule->ends_at->gt($now);
    }
}
