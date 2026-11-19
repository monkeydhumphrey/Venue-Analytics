<?php

require path_to('queries/DatabaseQueries.php');

$queries = new DatabaseQueries();
$rows = $queries->venues_with_featured_games();
$all_games = $queries->all_games();

$venues_by_id = [];
foreach ($rows as $row) {
    $id = $row['id'];

    if (!isset($venues_by_id[$id])) {
        $venues_by_id[$id] = [
            'id' => $id,
            'name_location' => $row['name'],
            'province' => $row['province'],
            'featured_games' => [],
        ];
    }

    if ($row['game_title'] !== null) {

        $venues_by_id[$id]['featured_games'][] = [
            'id' => $row['game_id'],
            'title' => $row['game_title'],
        ];
    }
}

$venues = array_values($venues_by_id);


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
    'all_games' => $all_games,
]);
