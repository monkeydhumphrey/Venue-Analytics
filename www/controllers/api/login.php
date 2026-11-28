<?php

require path_to('queries/DatabaseQueries.php');

$input = json_decode(file_get_contents('php://input'), true) ?? [];
$identifier = trim($input['identifier'] ?? '');

if ($identifier === '') {
    json_response(['error' => 'Email or cell number is required.'], 400);
}

$queries = new DatabaseQueries();
$member = $queries->find_member_by_identifier($identifier);

if (!$member) {
    json_response(['error' => 'No member found with that email or cell number.'], 404);
}

json_response(['id' => $member['id']]);