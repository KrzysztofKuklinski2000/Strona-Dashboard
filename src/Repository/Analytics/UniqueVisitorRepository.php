<?php

namespace App\Repository\Analytics;

use App\Exception\RepositoryException;
use App\Repository\AbstractRepository;
use PDO;
use Throwable;

class UniqueVisitorRepository extends AbstractRepository
{

    /**
     * @throws Throwable
     * @throws RepositoryException
     */
    public function recordVisit(string $visitorHash, string $createdAt, array $counterKeys): void
    {
        $this->beginTransaction();

        try {
            foreach ($counterKeys as $counterKey) {
                if ($this->insertEntry($visitorHash, $createdAt, $counterKey)) {
                    $this->incrementCounter($counterKey);
                    if ($counterKey['scope'] === 'total') {
                        $this->incrementCounter([
                            'scope' => 'new_day',
                            'period_start' => $createdAt,
                            'path' => '',
                        ]);
                    }
                }
            }
            $this->commit();
        } catch (Throwable $e) {
            $this->rollBack();
            throw $e;
        }
    }

    /**
     * @throws RepositoryException
     */
    public function deleteVisitorEntries(string $visitorIdHash): void
    {
        $this->runQuery("DELETE FROM visitor_counter_entries WHERE visitor_hash = :visitor_hash", [':visitor_hash' => $visitorIdHash]);
    }

    /**
     * @throws RepositoryException
     */
    public function getCount(string $scope, string $periodStart, string $path): int
    {
        $statement = $this->runQuery("SELECT unique_visitors 
                                FROM visitor_counters
                                WHERE scope = :scope 
                                  AND period_start = :period_start 
                                  AND path = :path ",
            [
                ':scope' => $scope,
                ':period_start' => $periodStart,
                ':path' => $path]
        );

        return (int)$statement->fetchColumn();
    }

    /**
     * @throws RepositoryException
     */
    public function getCountByPath(): array
    {
        $statement = $this->runQuery("SELECT path, unique_visitors
                                            FROM visitor_counters
                                            WHERE scope = 'page'
                                            ORDER BY unique_visitors DESC, path ASC"
        );

        return $statement->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /**
     * @throws RepositoryException
     */
    public function getCountByDay(string $from, string $to): array
    {
        $statement = $this->runQuery("SELECT period_start, unique_visitors
                                            FROM visitor_counters
                                            WHERE scope = 'day'
                                            AND period_start BETWEEN :from AND :to
                                            ORDER BY period_start ASC", [
                ':from' => $from,
                ':to' => $to
            ]
        );

        return $statement->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /**
     * @throws RepositoryException
     */
    public function deleteExpiredEntries(string $cutoffDate): int
    {
        $statement = $this->runQuery("DELETE FROM visitor_counter_entries WHERE created_at <= :cutoff_date", [':cutoff_date' => $cutoffDate]);

        return $statement->rowCount();
    }

    /**
     * @throws RepositoryException
     */
    private function insertEntry(string $visitorHash, string $createdAt, array $counterKey): bool
    {
        $statement = $this->runQuery('INSERT INTO visitor_counter_entries 
                                (visitor_hash, scope, period_start, path, created_at)  
                            VALUES (:visitor_hash, :scope, :period_start, :path, :created_at)
                            ON DUPLICATE KEY UPDATE visitor_hash = visitor_hash', [
            'visitor_hash' => $visitorHash,
            'scope' => $counterKey['scope'],
            'period_start' => $counterKey['period_start'],
            'path' => $counterKey['path'],
            'created_at' => $createdAt
        ]);
        return $statement->rowCount() === 1;
    }

    /**
     * @throws RepositoryException
     */
    private function incrementCounter(array $counterKey): void
    {
        $this->runQuery('INSERT INTO visitor_counters
                                (scope, period_start, path, unique_visitors)
                                VALUES (:scope, :period_start, :path, 1)
                                ON DUPLICATE KEY UPDATE unique_visitors = unique_visitors + 1', [
            'scope' => $counterKey['scope'],
            'period_start' => $counterKey['period_start'],
            'path' => $counterKey['path'],
        ]);
    }


}