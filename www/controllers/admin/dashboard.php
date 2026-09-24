<?php

$plays_this_month = 250;
$plays_last_month = 300;

$avg_plays_standard = 3.5;
$avg_plays_premium = 7.5;

$plays_by_day = [
    'Monday' => 50,
    'Tuesday' => 40,
    'Wednesday' => 0,
    'Thursday' => 35,
    'Friday' => 60,
    'Saturday' => 70,
    'Sunday' => 30
];

$top_games = [
    ['name' => 'Tetris', 'plays' => 120],
    ['name' => 'Pac-Man', 'plays' => 100],
    ['name' => 'Space Invaders', 'plays' => 80],
    ['name' => 'Donkey Kong', 'plays' => 60],
    ['name' => 'Galaga', 'plays' => 50],
    ['name' => 'Asteroids', 'plays' => 50]

];

view ('admin/dashboard', [
    'page_title' => 'Dashboard',
    'plays_this_month' => $plays_this_month,
    'plays_last_month' => $plays_last_month,
    'avg_plays_standard' => $avg_plays_standard,
    'avg_plays_premium' => $avg_plays_premium,
    'plays_by_day' => $plays_by_day,
    'top_games' => $top_games
]);