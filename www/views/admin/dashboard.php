<?php   
/**
 * @var string $page_title
 * @var int $plays_this_month
 * @var int $plays_last_month
 * @var float $avg_plays_standard
 * @var float $avg_plays_premium
 * @var array $plays_by_day
 * @var array $top_games
 */
?>

<!DOCTYPE html>
<html lang="en">

<?php view('partials/document-head', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
]);?>

<body>
    <h1><?=e($page_title)?></h1>
        <nav>
            <ul>
                <li><a href="/admin/members">Members</a></li>
                <li><a href="/admin/venues">Venues</a></li>
                <li><a href="/admin">Log Out</a></li>
            </ul>
        </nav>

        <main>

            <p>Plays this month: <?=e($plays_this_month)?></p>
            <p>Plays last month: <?=e($plays_last_month)?></p>

            <p>Average plays (Standard): <?=e($avg_plays_standard)?></p>
            <p>Average plays (Premium): <?=e($avg_plays_premium)?></p>

            <ul>
                <?php foreach ($plays_by_day as $day => $plays) { ?>
                    <li><?=e($day)?>: <?=e($plays)?></li>
                <?php } ?>
            </ul>

            <ul>
                <?php foreach ($top_games as $game) { ?>
                    <li><?=e($game['name'])?>: <?=e($game['plays'])?></li>
                <?php } ?>
            </ul>

        </main>
</body>
</html>