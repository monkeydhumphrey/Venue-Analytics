<?php

require path_to('queries/DatabaseQueries.php');

$venue_id = $_GET['venue_id'];
$game_id = $_GET['game_id'];

$queries = new DatabaseQueries();
$queries->remove_featured_game($venue_id, $game_id);

redirect('/admin/venues');