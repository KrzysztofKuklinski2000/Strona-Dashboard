<?php

declare(strict_types=1);

namespace App\Factories\ControllerFactories;

use App\Controller\PublicCsrfController;
use App\Core\ContextController;

final class PublicCsrfControllerFactory implements ControllerFactoryInterface
{
    public function createController(ContextController $contextController): PublicCsrfController
    {
        return new PublicCsrfController($contextController);
    }
}