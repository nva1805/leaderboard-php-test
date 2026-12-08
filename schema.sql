CREATE TABLE IF NOT EXISTS periods (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(80) NOT NULL,
    starts_on DATE NOT NULL,
    ends_on DATE NOT NULL,
    is_visible BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT valid_period_dates CHECK (starts_on <= ends_on),
    INDEX visible_period_dates (is_visible, starts_on, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS participants (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    display_name VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS scores (
    period_id INT UNSIGNED NOT NULL,
    participant_id INT UNSIGNED NOT NULL,
    points INT UNSIGNED NOT NULL,
    PRIMARY KEY (period_id, participant_id),
    INDEX period_points (period_id, points DESC, participant_id),
    FOREIGN KEY (period_id) REFERENCES periods (id),
    FOREIGN KEY (participant_id) REFERENCES participants (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
