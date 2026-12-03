<?php

// API routes will eventually go here.

$router->add("POST", "/api/login", "api/login.php");
$router->add("GET", "/api/member", "api/member.php");

$router->add("GET", "/api/wishlist", "api/wishlist.php");
$router->add("POST", "/api/wishlist", "api/wishlist.php");
$router->add("DELETE", "/api/wishlist/:game_id", "api/wishlist.php");

$router->add("GET", "/api/games", "api/games.php");

$router->add("GET", "/api/players/:game_id", "api/players.php");
$router->add("POST", "/api/plays", "api/plays.php");