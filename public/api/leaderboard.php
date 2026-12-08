<?php

use Leaderboard\Api;
use Leaderboard\Database;
use Leaderboard\Service\LeaderboardService;
use Leaderboard\Text;

require_once __DIR__ . '/../../src/Api.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Service/LeaderboardService.php';
require_once __DIR__ . '/../../src/Text.php';

const DEMO_PARTICIPANT_ID = 12;

Api::requireGet();

try {
    $periodId = Api::getPositiveInt('period_id');
    $page = Api::getPositiveInt('page', 1);
    $leaderboard = new LeaderboardService(Database::connect());
    $data = $leaderboard->getLeaderboard($periodId, $page, DEMO_PARTICIPANT_ID);

    if ($data === null) {
        Api::sendError(Text::PERIOD_NOT_FOUND, 404);
    }

    Api::send($data);
} catch (Throwable $error) {
    Api::sendServerError($error);
}
