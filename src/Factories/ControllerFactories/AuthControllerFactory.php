<?php

declare(strict_types=1);

namespace App\Factories\ControllerFactories;

use App\Controller\AbstractController;
use App\Controller\AuthController;
use App\Core\ContextController;
use App\Factories\SecurityFactories\AuthenticationFactory;
use PDO;

class AuthControllerFactory implements ControllerFactoryInterface
{
    public function __construct(private PDO $pdo)
    {

    }

    public function createController(ContextController $contextController): AbstractController
    {
        $authenticationFactory = new AuthenticationFactory($this->pdo, $contextController->config);

        $authentication = $authenticationFactory->createService();

        return new AuthController(
            $authentication,
            $contextController,
        );
    }
}
