<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteSetting extends Model
{
    public const PACKET_TRACER_LAB_MODE = 'packet_tracer_lab_mode';

    protected $fillable = [
        'key',
        'value',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function getBool(string $key, bool $default = false): bool
    {
        $raw = static::query()->where('key', $key)->value('value');
        if ($raw === null) {
            return $default;
        }

        return filter_var($raw, FILTER_VALIDATE_BOOLEAN);
    }

    public static function setBool(string $key, bool $value, ?int $userId = null): self
    {
        return static::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $value ? '1' : '0',
                'updated_by' => $userId,
            ]
        );
    }

    public static function isPacketTracerLabMode(): bool
    {
        return static::getBool(static::PACKET_TRACER_LAB_MODE, false);
    }
}
