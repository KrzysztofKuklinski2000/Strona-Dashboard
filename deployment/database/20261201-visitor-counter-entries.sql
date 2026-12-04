CREATE TABLE visitor_counter_entries
(
    visitor_hash    CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    scope ENUM('total', 'day', 'week', 'month', 'page') NOT NULL,
    period_start DATE NOT NULL,
    path            VARCHAR(255) NOT NULL,
    created_at DATE NOT NULL,
    PRIMARY KEY (visitor_hash, scope, period_start, path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;