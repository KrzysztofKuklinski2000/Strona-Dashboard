<?php
declare(strict_types=1);

$uniqueVisitors = $params['data']['uniqueVisitors'] ?? [];
$visitorsByPath = $params['data']['visitorsByPath'] ?? [];
$visitorsByDay = $params['data']['visitorsByDay'] ?? [];
$contentSummary = $params['data']['contentSummary'] ?? [];

$pageLabels = [
    '/' => 'Strona główna',
    '/aktualnosci' => 'Aktualności',
    '/grafik' => 'Grafik zajęć',
    '/galeria' => 'Galeria',
    '/galeria/training' => 'Galeria treningów',
    '/galeria/camp' => 'Galeria obozów',
    '/obozy' => 'Obozy',
    '/skladki' => 'Składki',
    '/zapisy' => 'Zapisy',
    '/kontakt' => 'Kontakt',
    '/status' => 'Regulamin',
    '/oyama' => 'Masutatsu Oyama',
    '/dojo-oath' => 'Przysięga dojo',
    '/wymagania-egzaminacyjne' => 'Wymagania egzaminacyjne',
];

$highestPathVisitorCount = $visitorsByPath === [] ? 0 : (int) max($visitorsByPath);

$statistics = [
    [
        'label' => 'Unikalni odwiedzający',
        'description' => 'Od początku pomiaru',
        'help' => 'Liczymy każdą przeglądarkę ze zgodą na statystyki raz od początku pomiaru. Jeśli jej identyfikator się zmieni, możemy policzyć ją ponownie.',
        'value' => (int) ($uniqueVisitors['total']['count'] ?? 0),
        'percentageChange' => $uniqueVisitors['total']['percentageChange'] ?? null,
        'comparisonLabel' => null,
        'icon' => 'fa-solid fa-chart-line',
        'class' => 'overview-stat-card--featured',
    ],
    [
        'label' => 'Dzisiaj',
        'description' => 'Od północy',
        'help' => 'Liczymy każdą przeglądarkę raz od północy, niezależnie od odwiedzonych podstron. Wliczamy także osoby, które odwiedzały stronę wcześniej.',
        'value' => (int) ($uniqueVisitors['today']['count'] ?? 0),
        'newCount' => (int) ($uniqueVisitors['today']['newCount'] ?? 0),
        'percentageChange' => $uniqueVisitors['today']['percentageChange'] ?? null,
        'comparisonLabel' => 'Względem wczoraj',
        'icon' => 'fa-solid fa-calendar-day',
        'class' => '',
    ],
    [
        'label' => 'Bieżący tydzień',
        'description' => 'Łącznie z dzisiaj',
        'help' => 'Liczymy każdą przeglądarkę raz od poniedziałku, nawet jeśli wraca w różne dni. To nie jest suma wyników dziennych.',
        'value' => (int) ($uniqueVisitors['week']['count'] ?? 0),
        'percentageChange' => $uniqueVisitors['week']['percentageChange'] ?? null,
        'comparisonLabel' => 'Względem poprzedniego tygodnia',
        'icon' => 'fa-solid fa-calendar-week',
        'class' => '',
    ],
    [
        'label' => 'Bieżący miesiąc',
        'description' => 'Łącznie z dzisiaj',
        'help' => 'Liczymy każdą przeglądarkę raz od pierwszego dnia miesiąca, nawet jeśli wraca w różnych tygodniach. To nie są ostatnie 30 dni.',
        'value' => (int) ($uniqueVisitors['month']['count'] ?? 0),
        'percentageChange' => $uniqueVisitors['month']['percentageChange'] ?? null,
        'comparisonLabel' => 'Względem poprzedniego miesiąca',
        'icon' => 'fa-solid fa-calendar-days',
        'class' => '',
    ],
];

$contentStatistics = [
    [
        'label' => 'Aktualności',
        'total' => (int) ($contentSummary['news']['total'] ?? 0),
        'statusValue' => (int) ($contentSummary['news']['published'] ?? 0),
        'percentage' => (float) ($contentSummary['news']['percentage'] ?? 0),
        'statusLabel' => 'opublikowanych',
        'icon' => 'fa-regular fa-newspaper',
        'url' => '/dashboard/news',
    ],
    [
        'label' => 'Strona główna',
        'total' => (int) ($contentSummary['homepagePosts']['total'] ?? 0),
        'statusValue' => (int) ($contentSummary['homepagePosts']['published'] ?? 0),
        'percentage' => (float) ($contentSummary['homepagePosts']['percentage'] ?? 0),
        'statusLabel' => 'opublikowanych',
        'icon' => 'fa-solid fa-house',
        'url' => '/dashboard/homepage',
    ],
    [
        'label' => 'Galeria',
        'total' => (int) ($contentSummary['gallery']['total'] ?? 0),
        'statusValue' => (int) ($contentSummary['gallery']['published'] ?? 0),
        'percentage' => (float) ($contentSummary['gallery']['percentage'] ?? 0),
        'statusLabel' => 'opublikowanych',
        'icon' => 'fa-solid fa-image',
        'url' => '/dashboard/gallery',
    ],
    [
        'label' => 'Ważne informacje',
        'total' => (int) ($contentSummary['importantPosts']['total'] ?? 0),
        'statusValue' => (int) ($contentSummary['importantPosts']['published'] ?? 0),
        'percentage' => (float) ($contentSummary['importantPosts']['percentage'] ?? 0),
        'statusLabel' => 'opublikowanych',
        'icon' => 'fa-solid fa-exclamation',
        'url' => '/dashboard/important_posts',
    ],
    [
        'label' => 'Grafik',
        'total' => (int) ($contentSummary['timetable']['total'] ?? 0),
        'statusValue' => (int) ($contentSummary['timetable']['published'] ?? 0),
        'percentage' => (float) ($contentSummary['timetable']['percentage'] ?? 0),
        'statusLabel' => 'opublikowanych',
        'icon' => 'fa-regular fa-calendar',
        'url' => '/dashboard/timetable',
    ],
    [
        'label' => 'Subskrybenci',
        'total' => (int) ($contentSummary['subscribers']['total'] ?? 0),
        'statusValue' => (int) ($contentSummary['subscribers']['active'] ?? 0),
        'percentage' => (float) ($contentSummary['subscribers']['percentage'] ?? 0),
        'statusLabel' => 'aktywnych',
        'icon' => 'fa-regular fa-bell',
        'url' => '/dashboard/subscribers',
    ]
];
?>

<h3 class="dashboard-action-header">Podsumowanie</h3>

<section class="overview-dashboard" aria-labelledby="overview-page-views-heading">
    <div class="overview-dashboard__heading">
        <div>
            <span>Ruch na stronie</span>
            <h4 id="overview-page-views-heading">Statystyki odwiedzin</h4>
        </div>
        <p>Unikalni odwiedzający publiczną część strony.</p>
    </div>

    <div class="overview-stats-grid">
        <?php foreach ($statistics as $statistic): ?>
            <article class="overview-stat-card <?= $statistic['class'] ?>">
                <div class="overview-stat-card__top">
                    <div class="overview-stat-card__icon" aria-hidden="true">
                        <i class="<?= $statistic['icon'] ?>"></i>
                    </div>
                    <span class="overview-stat-card__label"><?= $statistic['label'] ?></span>
                    <span class="overview-stat-card__help">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                            <circle cx="12" cy="12" r="9.25" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M12 11.5v4.75" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"/>
                            <circle cx="12" cy="8.5" r=".95" fill="currentColor"/>
                        </svg>
                        <span class="overview-stat-card__help-text"><?= e($statistic['help']) ?></span>
                    </span>
                </div>

                <div>
                    <strong class="overview-stat-card__value">
                        <?= number_format($statistic['value'], 0, ',', ' ') ?>
                    </strong>
                    <p class="overview-stat-card__description"><?= $statistic['description'] ?></p>
                    <?php if (isset($statistic['newCount'])): ?>
                        <p class="overview-stat-card__description">
                            W tym nowe przeglądarki: <strong><?= number_format($statistic['newCount'], 0, ',', ' ') ?></strong>
                        </p>
                    <?php endif; ?>
                    <?php if($statistic['comparisonLabel'] !== null): ?>
                        <?php $change = $statistic['percentageChange']; ?>

                        <?php if($change === null): ?>
                            <div class="overview-stat-card__trend overview-stat-card__trend--unavailable">
                                Brak danych do porównania
                            </div>
                        <?php else: ?>
                            <?php
                            if($change > 0) {
                                $trendClass = 'overview-stat-card__trend--positive';
                                $trendIcon = 'fa-arrow-trend-up';
                            }else if ($change < 0) {
                                $trendClass = 'overview-stat-card__trend--negative';
                                $trendIcon = 'fa-arrow-trend-down';
                            }else {
                                $trendClass = 'overview-stat-card__trend--neutral';
                                $trendIcon = 'fa-minus';
                            }
                            ?>

                            <div class="overview-stat-card__trend <?= $trendClass ?>">
                                <i class="fa-solid <?= $trendIcon ?>" aria-hidden="true"></i>

                                <strong>
                                    <?= $change > 0 ? '+' : '' ?>
                                    <?= number_format($change, 1, ',', ' ') ?>%
                                </strong>

                                <span><?= $statistic['comparisonLabel'] ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="overview-dashboard__layout">
        <div class="overview-dashboard__main">
            <section class="overview-chart" aria-labelledby="overview-chart-title">
                <div class="overview-dashboard__heading overview-chart__heading">
                    <div>
                        <span>Ostatnie 30 dni</span>
                        <h4 id="overview-chart-title">Unikalni odwiedzający dziennie</h4>
                    </div>
                    <p>Każdy odwiedzający jest liczony raz dziennie, niezależnie od liczby odwiedzonych podstron.</p>
                </div>

                <div class="overview-chart__canvas">
                    <canvas
                            id="overview-visitors-chart"
                            role="img"
                            aria-label="Wykres dziennej liczby unikalnych odwiedzających z ostatnich 30 dni"
                    >
                        Twoja przeglądarka nie obsługuje wykresów
                    </canvas>
                </div>
            </section>


            <details class="overview-page-views" data-overview-page-views open>
                <summary class="overview-page-views__summary" data-overview-page-views-toggle>
                    <span class="overview-page-views__heading">
                        <span>Podstrony</span>
                        <strong>Unikalni odwiedzający według strony</strong>
                    </span>
                    <span class="overview-page-views__description">
                        Liczba unikalnych odwiedzających każdy adres od początku pomiaru.
                    </span>
                    <span class="overview-page-views__toggle" aria-hidden="true">
                        <i class="fa-solid fa-chevron-down"></i>
                    </span>
                </summary>

                <div class="overview-page-views__content" data-overview-page-views-content>
                    <?php if ($visitorsByPath === []): ?>
                        <div class="overview-page-views__empty">
                            <i class="fa-regular fa-chart-bar" aria-hidden="true"></i>
                            <p>Brak zarejestrowanych odwiedzin podstron.</p>
                        </div>
                    <?php else: ?>
                        <div class="overview-page-views__list">
                            <?php foreach ($visitorsByPath as $path => $count): ?>
                                <?php
                                $count = (int) $count;
                                $share = $highestPathVisitorCount > 0
                                        ? (int) round(($count / $highestPathVisitorCount) * 100)
                                        : 0;
                                ?>
                                <article class="overview-page-view">
                                    <div class="overview-page-view__identity">
                                <span class="overview-page-view__icon" aria-hidden="true">
                                    <i class="fa-solid fa-arrow-trend-up"></i>
                                </span>
                                        <div>
                                            <strong><?= e($pageLabels[$path] ?? $path) ?></strong>
                                            <span><?= e($path) ?></span>
                                        </div>
                                    </div>

                                    <div class="overview-page-view__bar" aria-hidden="true">
                                        <span style="width: <?= $share ?>%"></span>
                                    </div>

                                    <div class="overview-page-view__count">
                                        <strong><?= number_format($count, 0, ',', ' ') ?></strong>
                                        <span>unikalnych odwiedzających</span>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </details>
        </div>

        <aside class="overview-content-sidebar" aria-labelledby="overview-content-heading">
            <div class="overview-content-sidebar__heading">
                <span>Zawartość strony</span>
                <h4 id="overview-content-heading">Stan modułów</h4>
                <p>Opublikowane i aktywne elementy.</p>
            </div>

            <div class="overview-content-sidebar__list">
                <?php foreach ($contentStatistics as $contentStatistic): ?>
                    <a class="overview-content-item" href="<?= $contentStatistic['url'] ?>">
                        <div class="overview-content-item__header">
                            <span class="overview-content-item__icon" aria-hidden="true">
                                <i class="<?= $contentStatistic['icon'] ?>"></i>
                            </span>

                            <div class="overview-content-item__details">
                                <strong><?= $contentStatistic['label'] ?></strong>

                                <span>
                                    <?= $contentStatistic['statusValue'] ?>
                                    z <?= $contentStatistic['total'] ?>
                                    <?= $contentStatistic['statusLabel'] ?>
                                </span>
                            </div>

                            <i class="fa-solid fa-chevron-right overview-content-item__arrow" aria-hidden="true"></i>
                        </div>

                        <div class="overview-content-item__summary">
                            <div
                                class="overview-content-item__progress"
                                role="progressbar"
                                aria-label="<?= $contentStatistic['label'] ?>"
                                aria-valuenow="<?= $contentStatistic['percentage'] ?>"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            >
                                <span style="width: <?= $contentStatistic['percentage'] ?>%"></span>
                            </div>
                            <strong>
                                <?= number_format($contentStatistic['percentage'], 1, ',', ' ') ?>%
                            </strong>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </aside>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.1/chart.umd.min.js"
        integrity="sha512-WoViKhKD4qI2WruSZqv9+kvM4WfFhUMQCLN4QlDTt5aU56fLQy2gYoxWIqlEnXqJy/+Ac5q/hk1oWfqnMDhwMA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script type="application/json" id="overview-visitors-data">
        <?=
    json_encode($visitorsByDay, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)
    ?>

</script>

<script src="/dashboard/overview-chart.js"></script>
