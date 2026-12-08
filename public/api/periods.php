<?php

use Leaderboard\Api;
use Leaderboard\Database;
use Leaderboard\Service\LeaderboardService;

require_once __DIR__ . '/../../src/Api.php';
require_once __DIR__ . '/../../src/Database.php';
require_once __DIR__ . '/../../src/Service/LeaderboardService.php';

Api::requireGet();

try {
    $leaderboard = new LeaderboardService(Database::connect());
    Api::send($leaderboard->getPeriods());
} catch (Throwable $error) {
    Api::sendServerError($error);
}
