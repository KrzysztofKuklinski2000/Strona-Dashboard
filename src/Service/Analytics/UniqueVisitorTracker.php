<?php

declare(strict_types=1);

namespace App\Service\Analytics;

use App\Core\Request;
use DateTimeImmutable;

class UniqueVisitorTracker
{
    /**
     * Przy zwykłym wejściu (GET) bierze adres z żądania i zwraca ścieżkę do licznika.
     * Zwraca null, gdy nie ma poprawnej ścieżki albo żądanie nie jest zwykłym wejściem.
     */
    public function getTrackablePath(Request $request): ?string {
        if (!$request->isGet()) {
            return null;
        }

        $requestUri = $request->getServerParam('REQUEST_URI', '');

        if (!is_string($requestUri)) {
            return null;
        }

        return $this->normalizePath($requestUri);
    }

    /**
     * Usuwa parametry adresu i końcowy ukośnik, np. /galeria/?utm_source=fb zamienia na /galeria.
     * Zostawia / dla strony głównej. Zwraca null dla pełnego adresu, braku ścieżki lub zbyt długiej ścieżki.
     */
    public function normalizePath(string $requestUri): ?string
    {
        $path = parse_url($requestUri, PHP_URL_PATH);

        if (!is_string($path) || !str_starts_with($requestUri, '/') || str_starts_with($requestUri, '//') || strlen($path) > 255) {
            return null;
        }

        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = substr($path, 0, -1);
        }

        return $path;
    }

    /**
     * Przygotowuje pięć liczników do sprawdzenia dla jednej wizyty. Sama nic nie nalicza.
     * Pusta ścieżka oznacza całą witrynę. Tylko licznik podstrony dostaje np. /galeria.
     * Data 1970-01-01 oznacza licznik bez okresu, a nie datę wizyty.
     */
    private function buildCounterKeys(string $path, DateTimeImmutable $visitDate): array {
        $dayStart = $visitDate->format('Y-m-d');
        $weekStart = $visitDate->modify('monday this week')->format('Y-m-d');
        $monthStart = $visitDate->format('Y-m-01');

        $wholeSite = '';
        $noPeriodStart = '1970-01-01';

        return [
            ['scope' => 'total', 'period_start' => $noPeriodStart, 'path' => $wholeSite],
            ['scope' => 'day',   'period_start' => $dayStart,      'path' => $wholeSite],
            ['scope' => 'week',  'period_start' => $weekStart,     'path' => $wholeSite],
            ['scope' => 'month', 'period_start' => $monthStart,    'path' => $wholeSite],
            ['scope' => 'page',  'period_start' => $noPeriodStart, 'path' => $path],
        ];
    }
}
