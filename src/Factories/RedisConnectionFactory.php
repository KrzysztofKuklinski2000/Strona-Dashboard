<?php
declare(strict_types=1);

namespace App\Factories;

use App\Core\Config;
use RuntimeException;
use Redis;

final readonly class RedisConnectionFactory
{
    public function __construct(private Config $config)
    {
    }

    public function create(): Redis {
        $settings = $this->config->getRedisConfig();
        $socket = $settings['socket'] ?? '';
        $host = $settings['host'] ?? '';
        $port = $settings['port'] ?? 6379;
        $password = $settings['password'] ?? '';



        if($socket === '' && $host === '') {
            throw new RuntimeException('Brak konfiguracji połączenia z Redisem.');
        }

        $redis = new Redis();

        if($socket !== '') {
            @$connected = $redis->connect($socket, 0, 1.0, read_timeout: 1.0);
        }else {
            @$connected = $redis->connect($host, $port, 1.0, read_timeout: 1.0);
        }

        if (!$connected) {
            throw new RuntimeException('Nie udało się połączyć z Redisem.');
        }

        if ($password !== '' && !$redis->auth($password)) {
            throw new RuntimeException('Nie udało się uwierzytelnić w Redisie.');
        }

        return $redis;

    }
}