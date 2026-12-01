<?php

require path_to('queries/DatabaseQueries.php');

$search = trim($_GET['search'] ?? '');

if ($search === '') {
    json_response([]);
}

$queries = new DatabaseQueries();
$games = $queries->search_games($search);

json_response($games);