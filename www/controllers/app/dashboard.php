<?php

// Temporary preview route for WK-08's static markup. Once WK-09's JS wiring
// swaps content inside the single "/" route, this view gets folded in there
// and this route goes away.

$page_title = "Board Game Social & Venue Tracker — My Dashboard";

// Hard-coded for now, this comes from the database/API starting WK-09.
$member = [
    'name' => 'Alexandra Chen',
    'initials' => 'AC',
    'email' => 'alexandra.chen@gmail.com',
    'cell' => '403-555-0142',
    'plan' => 'Premium',
];

$preferred_venues = [
    'The Gilded Meeple Cafe',
    'Critical Hit Games & Hobby',
];

$wishlist = [
    [
        'title' => 'Catan',
        'play_time' => 75,
        'players' => '3–4',
        'venue_text' => 'Featured at The Gilded Meeple Cafe',
        'venue_is_featured' => true,
    ],
    [
        'title' => 'Wingspan',
        'play_time' => 60,
        'players' => '1–5',
        'venue_text' => 'Not featured at your preferred venues',
        'venue_is_featured' => false,
    ],
    [
        'title' => 'Terraforming Mars',
        'play_time' => 120,
        'players' => '1–5',
        'venue_text' => 'Featured at Critical Hit Games & Hobby',
        'venue_is_featured' => true,
    ],
];

view('app/dashboard', [
    'page_title' => $page_title,
    'member' => $member,
    'preferred_venues' => $preferred_venues,
    'wishlist' => $wishlist,
]);