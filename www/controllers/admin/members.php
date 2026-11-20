<?php

require path_to('queries/DatabaseQueries.php');

$plan = $_GET['plan'] ?? null;
$sort_direction = $_GET['sort'] ?? 'ASC';

if ($plan !== null && !in_array($plan, ['standard', 'premium'], true)) {
    $plan = null;
}

$queries = new DatabaseQueries();
$rows = $queries->all_members_with_play_counts($plan, $sort_direction);

    
$members = [];
foreach ($rows as $row) {
    $members[] = [
        'full_name' => $row['full_name'],
        'email' => $row['email'],
        'cell_phone' => $row['cellphone'],
        'plan' => $row['current_plan'],
        'enrolled_on' => $row['date_of_enrollment'],
        'play_count' => $row['play_count'],
    ];
}

view('admin/members', [
    'page_title' => 'Member Data',
    'members' => $members,
    'selected_plan' => $plan,
    'selected_sort' => $sort_direction,
]);
