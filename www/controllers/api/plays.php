<?php

require path_to('queries/DatabaseQueries.php');

$input = json_decode(file_get_contents('php://input'), true) ?? [];

$game_id = $input['game_id'] ?? null;
$venue_id = $input['venue_id'] ?? null;
$date = $input['date'] ?? null;
$scores = $input['scores'] ?? [];

if ($game_id === null || $venue_id === null || $date === null || empty($scores)) {
    json_response(['error' => 'game_id, venue_id, date, and at least one score are required.'], 400);
}

$queries = new DatabaseQueries();
$play_id = $queries->create_play_with_scores($game_id, $venue_id, $date, $scores);

json_response(['id' => $play_id], 201);