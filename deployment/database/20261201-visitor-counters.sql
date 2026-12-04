CREATE TABLE visitor_counters
(
    scope ENUM('total', 'day', 'week', 'month', 'page') NOT NULL,
    period_start DATE NOT NULL,
    path            VARCHAR(255) NOT NULL,
    unique_visitors INT UNSIGNED NOT NULL,
    PRIMARY KEY (scope, period_start, path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;