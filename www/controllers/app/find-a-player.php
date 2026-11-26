<?php

// Temporary preview route for WK-08's static markup. Once WK-09's JS wiring
// swaps content inside the single "/" route, this view gets folded in there
// and this route goes away.

$page_title = "Board Game Social & Venue Tracker — Find a Player";

$game = 'Catan';

// Hard-coded for now, this comes from the database/API starting WK-09.
$players = [
    [
        'initials' => 'JB',
        'name' => 'Jordan Blake',
        'email' => 'jordan.blake@outlook.com',
        'cell' => '587-555-0119',
        'contact' => 'Email',
        'venues' => ['The Gilded Meeple Cafe', 'Glenmore Branch Library'],
    ],
    [
        'initials' => 'PN',
        'name' => 'Priya Nair',
        'email' => 'priya.nair@gmail.com',
        'cell' => '403-555-0188',
        'contact' => 'Text',
        'venues' => ['Critical Hit Games & Hobby'],
    ],
];

view('app/find-a-player', [
    'page_title' => $page_title,
    'game' => $game,
    'players' => $players,
]);