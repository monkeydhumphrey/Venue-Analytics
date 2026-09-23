<?php

$venues = [
    [
        'name_location' => 'Downtown Sports Complex',
        'province' => 'Alberta',
        'featured_games' => ['tetris', 'pong', 'pacman'],
    ],
    [
        'name_location' => 'Uptown Recreation Center',
        'province' => 'British Columbia',
        'featured_games' => ['donkey kong', 'frogger'],
    ],
    [
        'name_location' => 'Suburban Arcade',
        'province' => 'Ontario',
        'featured_games' => [],
    ],
    [
        'name_location' => 'City Gaming Hub',
        'province' => 'Quebec',
        'featured_games' => ['street fighter'],
    ],  
    [
        'name_location' => 'Riverside Playhouse',
        'province' => 'Alberta',
        'featured_games' => ['mario kart', 'metroid'],
    ],
];

$grouped_venues = [];
foreach ($venues as $venue) { 
    $province = $venue['province'];

    if (!isset($grouped_venues[$province])) {
        $grouped_venues[$province] = [];
    }
    $grouped_venues[$province][] = $venue;
}


view('admin/venues', [
    'page_title' => 'Venue Data',
    'grouped_venues' => $grouped_venues,
]);

