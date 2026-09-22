<?php

$members = [
    [
        'full_name' => 'Lebron Pratt',
        'email' => 'lebron.pratt@example.com',
        'cell_phone'=> '587-324-2424',
        'plan'=> 'premium',
        'enrolled_on'=> '2023-02-14',
        'play_count'=> 30,
    ],

    [
        'full_name' => 'Jordan James',
        'email' => 'jordan.james@example.com',
        'cell_phone'=> null,
        'plan'=> 'standard',
        'enrolled_on'=> '2023-02-14',
        'play_count'=> 41,
    ],

    [
        'full_name' => 'James Harden',
        'email' => 'james.harden@example.com',
        'cell_phone'=> '587-324-2424',
        'plan'=> 'premium',
        'enrolled_on'=> '2023-02-14',
        'play_count'=> 0,
    ],

    [
        'full_name' => 'Kevin Durant',
        'email' => 'kevin.durant@example.com',
        'cell_phone'=> '587-324-2424',
        'plan'=> 'standard',
        'enrolled_on'=> '2023-02-14',
        'play_count'=> 27,
    ]
];

view('admin/members', [
    'page_title' => 'Member Data',
    'members' => $members,
]);