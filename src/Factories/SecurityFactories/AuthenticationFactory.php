<?php

declare(strict_types=1);

namespace App\Factories\SecurityFactories;

use App\Core\Config;
use App\Factories\RedisConnectionFactory;
use App\Factories\ServiceFactories\ServiceFactoryInterface;
use App\Repository\AuthRepository;
use App\Security\Authenticator;
use App\Security\RedisRateLimiter;
use PDO;

final readonly class AuthenticationFactory implements ServiceFactoryInterface
{
    public function __construct(private PDO $pdo, private Config $config)
    {
    }

    public function createService(): Authenticator
    {
        $repository = new AuthRepository($this->pdo);
        return new Authenticator(
            $repository,
            fn (): RedisRateLimiter => new RedisRateLimiter(
                (new RedisConnectionFactory($this->config))->create(),
            ),
        );
    }
}
