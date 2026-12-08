<?php

namespace Leaderboard\Service;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

class LeaderboardService
{
    const PAGE_SIZE = 8;

    private PDO $database;

    public function __construct(PDO $database)
    {
        $this->database = $database;
    }

    public function getPeriods(): array
    {
        $rows = $this->database->query(
            'SELECT id, label, starts_on, ends_on FROM periods WHERE is_visible = 1 ORDER BY starts_on, id'
        )->fetchAll(PDO::FETCH_ASSOC);

        $today = (new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('Y-m-d');
        $periods = [];
        $latestStarted = null;
        $active = null;

        foreach ($rows as $period) {
            $period['id'] = (int) $period['id'];
            $periods[] = $period;

            if ($period['starts_on'] > $today) {
                continue;
            }
            $latestStarted = $period['id'];
            if ($period['ends_on'] >= $today) {
                $active = $period['id'];
            }
        }

        return [
            'periods' => $periods,
            'default_period_id' => $active ?? $latestStarted ?? $periods[0]['id'] ?? null
        ];
    }

    public function getLeaderboard(int $periodId, int $page, int $participantId): ?array
    {
        $query = <<<'SQL'
            WITH visible_period AS (
                SELECT id FROM periods WHERE id = :period_id AND is_visible = 1
            ), ranked_scores AS (
                SELECT s.participant_id, s.points,
                       RANK() OVER (ORDER BY s.points DESC) AS rank_no,
                       (ROW_NUMBER() OVER (ORDER BY s.points DESC, s.participant_id) - 1)
                           DIV :page_size + 1 AS page_number
                FROM scores s
                JOIN visible_period p ON p.id = s.period_id
            ), page_info AS (
                SELECT COUNT(*) AS total_items,
                       COALESCE(MAX(page_number), 1) AS total_pages,
                       LEAST(CAST(:requested_page AS SIGNED), COALESCE(MAX(page_number), 1)) AS current_page
                FROM ranked_scores
            )
            SELECT pg.total_items, pg.total_pages, pg.current_page,
                   entry.page_number, entry.participant_id, person.display_name, entry.rank_no, entry.points
            FROM visible_period
            CROSS JOIN page_info pg
            LEFT JOIN ranked_scores entry
                ON entry.page_number = pg.current_page OR entry.participant_id = :participant_id
            LEFT JOIN participants person ON person.id = entry.participant_id
            ORDER BY entry.points DESC, entry.participant_id
            SQL;

        $statement = $this->database->prepare($query);
        $statement->execute([
            'period_id' => $periodId,
            'page_size' => self::PAGE_SIZE,
            'requested_page' => $page,
            'participant_id' => $participantId
        ]);

        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        return $rows === [] ? null : $this->formatLeaderboard($rows, $participantId);
    }

    private function formatLeaderboard(array $rows, int $participantId): array
    {
        $summary = $rows[0];
        $currentPage = (int) $summary['current_page'];
        $items = [];
        $myRank = null;
        foreach ($rows as $row) {
            if ($row['participant_id'] === null) {
                continue;
            }
            $entry = [
                'participant_id' => (int) $row['participant_id'],
                'display_name' => $row['display_name'],
                'rank' => (int) $row['rank_no'],
                'points' => (int) $row['points']
            ];
            if ((int) $row['page_number'] === $currentPage) {
                $items[] = $entry;
            }
            if ($entry['participant_id'] === $participantId) {
                $myRank = [
                    'rank' => $entry['rank'],
                    'points' => $entry['points'],
                    'display_name' => $entry['display_name']
                ];
            }
        }

        return [
            'items' => $items,
            'pagination' => [
                'page' => $currentPage,
                'page_size' => self::PAGE_SIZE,
                'total_items' => (int) $summary['total_items'],
                'total_pages' => (int) $summary['total_pages']
            ],
            'my_rank' => $myRank
        ];
    }
}