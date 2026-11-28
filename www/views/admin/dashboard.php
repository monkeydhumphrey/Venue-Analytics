<?php

/**
 * @var string $page_title
 * @var int $plays_this_month
 * @var int $plays_last_month
 * @var float $avg_plays_standard
 * @var float $avg_plays_premium
 * @var array $plays_by_day
 * @var array $top_games
 * @var string|null $previous_login_message
 */
?>

<!DOCTYPE html>
<html lang="en">

<?php view('partials/document-head', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
]); ?>

<body>
    <h1><?= e($page_title) ?></h1>

    <?php if ($previous_login_message): ?>
        <p class="previous-login"><?= e($previous_login_message) ?></p>
    <?php endif; ?>

    <nav>
        <ul>
            <li><a href="/admin/members">Members</a></li>
            <li><a href="/admin/venues">Venues</a></li>
            <li><a href="/admin/logout">Log Out</a></li>
        </ul>
    </nav>

    <main>

        <div class="stat-row">
            <p class="stat">Plays this month: <?= e($plays_this_month) ?></p>
            <p class="stat">Plays last month: <?= e($plays_last_month) ?></p>

            <p class="stat">Average plays (Standard): <?= e($avg_plays_standard) ?></p>
            <p class="stat">Average plays (Premium): <?= e($avg_plays_premium) ?></p>
        </div>

        <div class="two-col">
            <div>
                <h2>Plays by Day</h2>
                <div class="bar-chart">
                    <?php foreach ($plays_by_day as $day => $plays) { ?>
                        <div class="bar-row">
                            <span class="bar-label"><?= e($day) ?></span>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: <?= e(round($plays / $max_day_plays * 100)) ?>%"></div>
                            </div>
                            <span class="bar-value"><?= e($plays) ?></span>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div>
                <h2>Top Games</h2>
                <div class="bar-chart">
                    <?php foreach ($top_games as $game) { ?>
                        <div class="bar-row">
                            <span class="bar-label"><?= e($game['name']) ?></span>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: <?= e(round($game['plays'] / $max_game_plays * 100)) ?>%"></div>
                            </div>
                            <span class="bar-value"><?= e($game['plays']) ?></span>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>


    </main>
</body>

</html>