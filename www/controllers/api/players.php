<?php

require path_to('queries/DatabaseQueries.php');

$game_id = $_GET['game_id'] ?? null;
$member_id = $_GET['member_id'] ?? null;

if ($game_id === null || $member_id === null) {
    json_response(['error' => 'game_id and member_id are required.'], 400);
}

$queries = new DatabaseQueries();

$connections = $queries->connections_with_game_status($member_id, $game_id);
$venues = $queries->venues_featuring_game($game_id);

json_response([
    'has_connections' => count($connections) > 0,
    'connections' => array_map(function ($connection) {
        return [
            'id' => $connection['id'],
            'full_name' => $connection['full_name'],
            'email' => $connection['email'],
            'cellphone' => $connection['cellphone'],
            'preferred_contact_method' => $connection['preferred_contact_method'],
            'wants_game' => (bool) $connection['wants_game'],
            'preferred_venue_names' => $connection['preferred_venue_names'],
        ];
    }, $connections),
    'venues' => $venues,
]);