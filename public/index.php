<?php

use Leaderboard\Text;

require_once __DIR__ . '/../src/Text.php';

$escape = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="<?= $escape(Text::LANGUAGE) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape(Text::TITLE) ?></title>
    <link rel="stylesheet" href="assets/app.css">
    <script type="module" src="assets/app.js"></script>
</head>
<body>
    <main class="stage">
        <h1><?= $escape(Text::TITLE) ?></h1>
        <nav id="periods" class="period-list" aria-label="<?= $escape(Text::PERIODS_LABEL) ?>" hidden></nav>

        <p id="view-status" class="view-status" role="status" data-unavailable="<?= $escape(Text::DATA_UNAVAILABLE) ?>" hidden></p>
        <noscript>
            <p><?= $escape(Text::JAVASCRIPT_REQUIRED) ?></p>
        </noscript>

        <section id="scoreboard" class="scoreboard" aria-label="<?= $escape(Text::RESULTS_LABEL) ?>" hidden>
            <ol id="rank-rows" class="rank-rows" aria-label="<?= $escape(Text::RANK_ROWS_LABEL) ?>" role="list"></ol>
            <p id="empty-board" class="empty-board" hidden><?= $escape(Text::EMPTY_BOARD) ?></p>

            <section class="personal" aria-labelledby="personal-heading">
                <h2 id="personal-heading"><?= $escape(Text::PERSONAL_HEADING) ?></h2>
                <p id="personal-empty" hidden><?= $escape(Text::PERSONAL_EMPTY) ?></p>
                <dl id="personal-summary" class="personal-summary" hidden>
                    <div>
                        <dt class="sr-only"><?= $escape(Text::RANK_LABEL) ?></dt>
                        <dd id="personal-rank"></dd>
                    </div>
                    <div>
                        <dt class="sr-only"><?= $escape(Text::ACCOUNT_LABEL) ?></dt>
                        <dd id="personal-name" class="display-name"></dd>
                    </div>
                    <div>
                        <dt class="sr-only"><?= $escape(Text::POINTS_LABEL) ?></dt>
                        <dd id="personal-points"></dd>
                    </div>
                </dl>
            </section>

            <nav id="pagination" class="pagination" aria-label="<?= $escape(Text::PAGINATION_LABEL) ?>" hidden></nav>
        </section>
    </main>

    <template id="rank-row-template">
        <li class="score-entry">
            <span class="rank-number" data-rank-number></span>
            <span class="display-name" data-display-name></span>
            <span class="points" data-points></span>
        </li>
    </template>
</body>
</html>
