<?php

namespace App\Factories\ServiceFactories\Analytics;

use App\Factories\ServiceFactories\ServiceFactoryInterface;
use App\Repository\Analytics\UniqueVisitorRepository;
use App\Service\Analytics\UniqueVisitorTracker;
use PDO;

readonly class UniqueVisitorTrackerFactory implements ServiceFactoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function createService(): UniqueVisitorTracker
    {
        return new UniqueVisitorTracker(new UniqueVisitorRepository($this->pdo));
    }
}