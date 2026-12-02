<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class RealtimeBroadcaster
{
    public const VERSION_KEY = 'tn_realtime_version';
    public const EVENT_KEY = 'tn_realtime_event';

    public static function touch(string $type, string $message): void
    {
        $version = (string) round(microtime(true) * 1000);

        Cache::put(self::VERSION_KEY, $version, now()->addHours(12));
        Cache::put(self::EVENT_KEY, [
            'type' => $type,
            'message' => $message,
            'version' => $version,
            'at' => now()->toIso8601String(),
        ], now()->addHours(12));
    }

    public static function current(): array
    {
        return Cache::get(self::EVENT_KEY, [
            'type' => 'init',
            'message' => 'Terhubung ke stream real-time TaniNiaga',
            'version' => (string) Cache::get(self::VERSION_KEY, '0'),
            'at' => now()->toIso8601String(),
        ]);
    }
}
