<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\Database;
use App\Repository\Analytics\UniqueVisitorRepository;
use Symfony\Component\Dotenv\Dotenv;

if(PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
require_once $root . '/vendor/autoload.php';

try {
    (new Dotenv())->loadEnv($root . '/.env', defaultEnv: 'prod');

    $config = new Config(require $root . '/config/config.php');
    $database = new Database($config->getDbConfig());
    $repository = new UniqueVisitorRepository($database->connect());


    $today = new DateTimeImmutable('today', new DateTimeZone('Europe/Warsaw'));
    $cutoffDate = $today->modify('-365 days')->format('Y-m-d');

    $deleted = $repository->deleteExpiredEntries($cutoffDate);
    printf("Usunięto %d wpisów z datą do %s włącznie.\n", $deleted, $cutoffDate);
}catch (Throwable $e){
    fwrite(STDERR, 'Błąd sprzątania wpisów: '. $e::class. PHP_EOL);
    exit(1);
}


