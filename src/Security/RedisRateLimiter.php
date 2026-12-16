<?php

namespace App\Security;

use RuntimeException;
use Redis;

final readonly class RedisRateLimiter
{
    public function __construct(private Redis $redis)
    {
    }


    public function consume(string $key, int $maxAttempts, int $windowSeconds): bool {
        if($maxAttempts < 1 || $windowSeconds < 1) {
            throw new RuntimeException('Limit prób i czas muszą być większe od zera.');
        }

        $script = "
            local attempts = redis.call('INCR', KEYS[1])
            if attempts == 1 then 
                redis.call('EXPIRE', KEYS[1], ARGV[1])
            end
            
            return attempts
        ";

        $attempts = $this->redis->eval($script, [$key, $windowSeconds], 1);

        if(!is_int($attempts)) {
            throw new RuntimeException('Nie udało się odczytać licznika prób z Redisa.');
        }

        return $attempts <= $maxAttempts;
    }
}