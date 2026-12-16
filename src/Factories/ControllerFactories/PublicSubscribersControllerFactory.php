<?php

declare(strict_types=1);

namespace App\Factories\ControllerFactories;

use App\Controller\PublicSubscribersController;
use App\Core\ContextController;
use App\Factories\RedisConnectionFactory;
use App\Factories\ServiceFactories\ContactProviderFactory;
use App\Factories\ServiceFactories\SubscriptionServiceFactory;
use App\Security\RedisRateLimiter;
use App\Security\TurnstileVerifier;
use App\View\PublicPageRenderer;
use PDO;

readonly class PublicSubscribersControllerFactory implements ControllerFactoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function createController(ContextController $contextController): PublicSubscribersController
    {
        $serviceFactory = new SubscriptionServiceFactory(
            $this->pdo,
            $contextController->config
        );

        $service = $serviceFactory->createService();

        $contactProvider = (new ContactProviderFactory($this->pdo))
            ->createService();

        $renderer = new PublicPageRenderer(
            $contextController,
            $contactProvider,
        );

        $turnstileSecretKey = $contextController->config->getTurnstileConfig()['secret_key'] ?? '';

        $turnstileVerifier = new TurnstileVerifier($turnstileSecretKey);

        return new PublicSubscribersController(
            $service,
            $renderer,
            $turnstileVerifier,
            static fn (): RedisRateLimiter => new RedisRateLimiter(
                (new RedisConnectionFactory($contextController->config))->create(),
            ),
            $contextController,
        );
    }
}
