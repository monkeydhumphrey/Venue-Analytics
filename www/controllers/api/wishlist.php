<?php

require path_to('queries/DatabaseQueries.php');

$queries = new DatabaseQueries();
$method = $_SERVER['REQUEST_METHOD'];



if ($method === 'GET') {
    $member_id = $_GET['member_id'] ?? null;

    if ($member_id === null) {
        json_response(['error' => 'member_id is required.'], 400);
    }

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
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $member_id = $input['member_id'] ?? null;
    $game_id = $input['game_id'] ?? null;

    if ($member_id === null || $game_id === null) {
        json_response(['error' => 'member_id and game_id are required.'], 400);
    }

    $queries->add_to_wishlist($member_id, $game_id);

    $game = $queries->find_game_by_id($game_id);

    if (!$game) {
        json_response(['error' => 'No game found with that id.'], 404);
    }

    json_response([
        'id' => $game['id'],
        'title' => $game['title'],
        'min_players' => $game['min_players'],
        'max_players' => $game['max_players'],
        'play_time_minutes' => $game['play_time_minutes'],
        'featuring_preferred_venues' => $queries->preferred_venues_featuring_game($member_id, $game['id']),
    ], 201);
}

if ($method === 'DELETE') {
    $member_id = $_GET['member_id'] ?? null;
    $game_id = $_GET['game_id'] ?? null;

    if ($member_id === null || $game_id === null) {
        json_response(['error' => 'member_id and game_id are required.'], 400);
    }

    $queries->remove_from_wishlist($member_id, $game_id);

    json_response(['success' => true]);
}
