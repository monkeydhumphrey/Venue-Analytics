<?php

require path_to('queries/DatabaseQueries.php');

$venue_id = $_GET['venue_id'];
$game_id = $_POST['game_id'];

$queries = new DatabaseQueries();

if ($queries->is_game_already_featured($venue_id, $game_id)) {
    // Already featured at this venue -- nothing to do.
} elseif ($queries->count_featured_games($venue_id) >= 3) {
    // Already at the 3-game cap -- nothing to do.
} else {
    $queries->add_featured_game($venue_id, $game_id);
}

redirect('/admin/venues');
