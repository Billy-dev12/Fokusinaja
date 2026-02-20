<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Cache;

class CacheLayer
{
    public function remember(string $key, \Closure $callback, int $ttlSeconds = 3600)
    {
        return Cache::remember($key, $ttlSeconds, $callback);
    }
}
