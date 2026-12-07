<?php

declare(strict_types=1);

use App\Core\Config;
use App\Core\Database;
use App\Repository\Dashboard\SubscriberRepository;
use Symfony\Component\Dotenv\Dotenv;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
require_once $root . '/vendor/autoload.php';

try {
    (new Dotenv())->loadEnv($root . '/.env', defaultEnv: 'prod');

    $config = new Config(require $root . '/config/config.php');
    $database = new Database($config->getDbConfig());
    $repository = new SubscriberRepository($database->connect());

    $deleted = $repository->deleteExpiredPendingSubscriptions();
    printf("Usunięto wygasłe, niepotwierdzone zapisy: %d.\n", $deleted);
} catch (Throwable $e) {
    fwrite(STDERR, 'Błąd sprzątania subskrybentów: ' . $e::class . PHP_EOL);
    exit(1);
}


