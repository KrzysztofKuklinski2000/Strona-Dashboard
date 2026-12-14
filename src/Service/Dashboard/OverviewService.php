<?php

declare(strict_types=1);

namespace App\Service\Dashboard;

use App\Exception\RepositoryException;
use App\Exception\ServiceException;
use App\Repository\Analytics\UniqueVisitorRepository;
use App\Repository\Dashboard\OverviewRepository;
use DateTimeImmutable;
use DateTimeZone;
use Exception;

readonly class OverviewService
{
    public function __construct(
        private OverviewRepository $overviewRepository,
        private UniqueVisitorRepository $uniqueVisitorRepository,
    )
    {
    }

    /**
     * @throws ServiceException
     * @throws Exception
     */
    public function getOverviewData(): array
    {
        $today = new DateTimeImmutable('today', new DateTimeZone('Europe/Warsaw'));
        $week = $today->modify('monday this week')->format('Y-m-d');
        $month = $today->format('Y-m-01');
        $firstDay = $today->modify('-29 days');




        try {
            $contentSummary = $this->overviewRepository->getContentSummary();
            $total = $this->uniqueVisitorRepository->getCount('total', '1970-01-01', '');
            $newVisitorsToday = $this->uniqueVisitorRepository->getCount('new_day', $today->format('Y-m-d'), '');
            $visiteToday = $this->uniqueVisitorRepository->getCount('day', $today->format('Y-m-d'), '');
            $visiteThisWeek = $this->uniqueVisitorRepository->getCount('week', $week, '');
            $visiteThisMonth = $this->uniqueVisitorRepository->getCount('month', $month, '');
            $visitorsByPath = $this->uniqueVisitorRepository->getCountByPath();
            $dailyCounts = $this->uniqueVisitorRepository->getCountByDay($firstDay->format('Y-m-d'), $today->format('Y-m-d'));

            $yesterdayCount = (int) ($dailyCounts[$today->modify('-1 day')->format('Y-m-d')] ?? 0);

            $lastWeekCount = $this->uniqueVisitorRepository->getCount(
                'week', $today->modify('monday last week')->format('Y-m-d'), ''
            );

            $lastMonthCount = $this->uniqueVisitorRepository->getCount(
                'month', $today->modify('first day of last month')->format('Y-m-d'), ''
            );


        } catch (RepositoryException $e) {
            throw new ServiceException('Nie udało się pobrać statystyk', 500, $e);
        }

        $visitorsByDay = [];

        for ($day = $firstDay; $day <= $today; $day = $day->modify('+1 day')) {
            $date = $day->format('Y-m-d');
            $visitorsByDay[$date] = (int) ($dailyCounts[$date] ?? 0);
        }

        return [
            'contentSummary' => $this->groupContentSummary($contentSummary),
            'visitorsByPath' => $visitorsByPath,
            'visitorsByDay' => $visitorsByDay,
            'uniqueVisitors' => [
                'total' => ['count' => $total],
                'today' => [
                    'count' => $visiteToday,
                    'newCount' => $newVisitorsToday,
                    'percentageChange' => $yesterdayCount > 0
                        ? $this->calculateSharePercentage($visiteToday - $yesterdayCount, $yesterdayCount)
                        : null,
                ],
                'week' => [
                    'count' => $visiteThisWeek,
                    'percentageChange' => $lastWeekCount > 0
                        ? $this->calculateSharePercentage($visiteThisWeek - $lastWeekCount, $lastWeekCount)
                        : null,
                ],
                'month' => [
                    'count' => $visiteThisMonth,
                    'percentageChange' => $lastMonthCount > 0
                        ? $this->calculateSharePercentage($visiteThisMonth - $lastMonthCount, $lastMonthCount)
                        : null,
                ],
            ],
        ];
    }

    private function groupContentSummary(array $contentSummary): array
    {
        return [
            'news' => [
                'total' => $contentSummary['totalNews'],
                'published' => $contentSummary['publishedNews'],
                'percentage' => $this->calculateSharePercentage(
                    $contentSummary['publishedNews'],
                    $contentSummary['totalNews']
                ),
            ],
            'homepagePosts' => [
                'total' => $contentSummary['totalHomepagePosts'],
                'published' => $contentSummary['publishedHomepagePosts'],
                'percentage' => $this->calculateSharePercentage(
                    $contentSummary['publishedHomepagePosts'],
                    $contentSummary['totalHomepagePosts']
                ),
            ],
            'gallery' => [
                'total' => $contentSummary['totalGallery'],
                'published' => $contentSummary['publishedGallery'],
                'percentage' => $this->calculateSharePercentage(
                    $contentSummary['publishedGallery'],
                    $contentSummary['totalGallery']
                ),
            ],
            'importantPosts' => [
                'total' => $contentSummary['totalImportantPosts'],
                'published' => $contentSummary['publishedImportantPosts'],
                'percentage' => $this->calculateSharePercentage(
                    $contentSummary['publishedImportantPosts'],
                    $contentSummary['totalImportantPosts']
                ),
            ],
            'timetable' => [
                'total' => $contentSummary['totalTimetable'],
                'published' => $contentSummary['publishedTimetable'],
                'percentage' => $this->calculateSharePercentage(
                    $contentSummary['publishedTimetable'],
                    $contentSummary['totalTimetable']
                ),
            ],
            'subscribers' => [
                'total' => $contentSummary['totalSubscribers'],
                'active' => $contentSummary['activeSubscribers'],
                'percentage' => $this->calculateSharePercentage(
                    $contentSummary['activeSubscribers'],
                    $contentSummary['totalSubscribers']
                ),
            ]
        ];
    }

    private function calculateSharePercentage(int $part, int $total): float
    {
        if ($total === 0) {
            return 0.0;
        }

        return round(($part / $total) * 100, 1);
    }
}
