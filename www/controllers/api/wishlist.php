<?php

require path_to('queries/DatabaseQueries.php');

$member_id = $_GET['member_id'] ?? null;

if ($member_id === null) {
    json_response(['error' => 'member_id is required.'], 400);
}

$queries = new DatabaseQueries();
$games = $queries->wishlist_games_for_member($member_id);

$wishlist = [];

foreach ($games as $game) {
    $wishlist[] = [
        'id' => $game['id'],
        'title' => $game['title'],
        'min_players' => $game['min_players'],
        'max_players' => $game['max_players'],
        'play_time_minutes' => $game['play_time_minutes'],
        'featuring_preferred_venues' => $queries->preferred_venues_featuring_game($member_id, $game['id']),
    ];
}

json_response($wishlist);