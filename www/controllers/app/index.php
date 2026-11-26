<?php

// This is a CONTROLLER. A route in www/routes/web.php points here, and its
// job is to gather up whatever the page needs and then hand off to a view
// that does the actual displaying.
//
// Rule of thumb for the whole course: controllers decide WHAT to show,
// views decide HOW it looks. Controllers don't echo markup.

$page_title = "Board Game Social & Venue Tracker — Sign In";

view('app/index', [
    'page_title' => $page_title,
]);
