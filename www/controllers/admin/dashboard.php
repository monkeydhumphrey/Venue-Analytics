<?php

require path_to('queries/DatabaseQueries.php');

$queries = new DatabaseQueries();

$previous_login_message = null;

if (!isset($_COOKIE['previous_login_shown'])) {

    $previous_login_at = $_SESSION['previous_login_at'] ?? null;

    if ($previous_login_at === null) {
        $previous_login_message = "Welcome! This is your first time logging in.";
    } else {
        $utc = new DateTime($previous_login_at, new DateTimeZone('UTC'));
        $utc->setTimezone(new DateTimeZone('America/Edmonton'));
        $previous_login_message = "You last logged in on " . $utc->format('F j, Y g:i A T') . ".";
    }

    setcookie('previous_login_shown', '1', time() + 60 * 60 * 24 * 365, '/');
}

$totals = $queries->plays_this_vs_last_month();
$plays_this_month = $totals['this_month'];
$plays_last_month = $totals['last_month'];


// $plays_this_month = 250;
// $plays_last_month = 300;

$plan_avgs = $queries->avg_plays_by_plan();
$avg_plays_standard = $plan_avgs['standard_avg'];
$avg_plays_premium = $plan_avgs['premium_avg'];


// $avg_plays_standard = 3.5;
// $avg_plays_premium = 7.5;

// $plays_by_day = [
//     'Monday' => 50,
//     'Tuesday' => 40,
//     'Wednesday' => 0,
//     'Thursday' => 35,
//     'Friday' => 60,
//     'Saturday' => 70,
//     'Sunday' => 30
// ];

$day_counts = $queries->plays_by_day_of_week();
$plays_by_day = [
    'Monday' => $day_counts['monday'],
    'Tuesday' => $day_counts['tuesday'],
    'Wednesday' => $day_counts['wednesday'],
    'Thursday' => $day_counts['thursday'],
    'Friday' => $day_counts['friday'],
    'Saturday' => $day_counts['saturday'],
    'Sunday' => $day_counts['sunday']
];

$max_day_plays = max($plays_by_day) ?: 1;

// $top_games = [
//     ['name' => 'Tetris', 'plays' => 120],
//     ['name' => 'Pac-Man', 'plays' => 100],
//     ['name' => 'Space Invaders', 'plays' => 80],
//     ['name' => 'Donkey Kong', 'plays' => 60],
//     ['name' => 'Galaga', 'plays' => 50],
//     ['name' => 'Asteroids', 'plays' => 50]

// ];

$top_games_raw = $queries->top_five_games();
$top_games = [];

foreach ($top_games_raw as $row) {
    $top_games[] = [
        'name' => $row['title'],
        'plays' => $row['play_count']
    ];
}

$max_game_plays = !empty($top_games) ? max(array_column($top_games, 'plays')) : 1;

view('admin/dashboard', [
    'page_title' => 'Dashboard',
    'plays_this_month' => $plays_this_month,
    'plays_last_month' => $plays_last_month,
    'avg_plays_standard' => $avg_plays_standard,
    'avg_plays_premium' => $avg_plays_premium,
    'plays_by_day' => $plays_by_day,
    'top_games' => $top_games,
    'previous_login_message' => $previous_login_message,
    'max_day_plays' => $max_day_plays,
    'max_game_plays' => $max_game_plays,
]);
    