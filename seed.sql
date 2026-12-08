SET NAMES utf8mb4;

START TRANSACTION;

INSERT IGNORE INTO periods (id, label, starts_on, ends_on, is_visible)
SELECT id, CONCAT('Tháng ', DATE_FORMAT(starts_on, '%c/%Y')), starts_on, LAST_DAY(starts_on), TRUE
FROM (
    SELECT id, DATE_ADD(
        MAKEDATE(YEAR(UTC_TIMESTAMP() + INTERVAL 7 HOUR), 1),
        INTERVAL month_offset MONTH
    ) AS starts_on
    FROM (
        SELECT 1 AS id, 9 AS month_offset
        UNION ALL SELECT 3, 11
    ) AS period_offsets
) AS seed_periods;

INSERT IGNORE INTO participants (id, display_name) VALUES
    (1, 'Nguyễn Văn A'), (2, 'Nguyễn Văn B'), (3, 'Nguyễn Văn C'),
    (4, 'Trần Văn A'), (5, 'Trần Văn B'), (6, 'Trần Văn C'),
    (7, 'Lê Văn A'), (8, 'Lê Văn B'), (9, 'Lê Văn C'),
    (10, 'Bùi Văn A'), (11, 'Bùi Văn B'), (12, 'Bùi Văn C');

INSERT IGNORE INTO participants (id, display_name)
SELECT base_participant.id + copies.id_offset, base_participant.display_name
FROM participants AS base_participant
CROSS JOIN (
    SELECT 12 AS id_offset
    UNION ALL SELECT 24
) AS copies
WHERE base_participant.id BETWEEN 1 AND 12;

INSERT IGNORE INTO scores (period_id, participant_id, points)
SELECT 1, id, 1200 - MOD(id * 149, 980) FROM participants WHERE id BETWEEN 1 AND 8
UNION ALL
SELECT 3, id, CASE WHEN id = 9 THEN 1210 ELSE 1850 - id * 80 END
FROM participants WHERE id BETWEEN 1 AND 12;

INSERT IGNORE INTO scores (period_id, participant_id, points)
SELECT base_score.period_id, base_score.participant_id + copies.id_offset,
       GREATEST(CAST(base_score.points AS SIGNED) - copies.points_offset, 0)
FROM scores AS base_score
CROSS JOIN (
    SELECT 12 AS id_offset, 217 AS points_offset
    UNION ALL SELECT 24, 493
) AS copies
WHERE base_score.period_id IN (1, 3) AND base_score.participant_id BETWEEN 1 AND 12;

COMMIT;
