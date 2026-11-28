<?php

require path_to('queries/DatabaseQueries.php');

$member_id = $_GET['member_id'] ?? null;

if ($member_id === null) {
    json_response(['error' => 'member_id is required.'], 400);
}

$queries = new DatabaseQueries();
$member = $queries->find_member_by_id($member_id);

if (!$member) {
    json_response(['error' => 'No member found with that id.'], 404);
}

$preferred_venues = $queries->preferred_venues_for_member($member_id);

json_response([
    'id' => $member['id'],
    'full_name' => $member['full_name'],
    'email' => $member['email'],
    'cellphone' => $member['cellphone'],
    'current_plan' => $member['current_plan'],
    'preferred_venues' => $preferred_venues,
]);