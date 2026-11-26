<?php

/**
 * @var string   $page_title
 * @var string   $game
 * @var iterable $players
 */
?>

<!DOCTYPE html>
<html lang="en">

<?php
view('partials/document-head', [
    'page_title' => $page_title,
    'stylesheet' => '/styles/app.css',
]);
?>

<body>
    <div class="app-shell">
        <div class="find-player">

            <header class="find-player__header">
                <a href="/personal-dashboard" class="find-player__back" aria-label="Back to Personal Dashboard">←</a>
                <h1 class="find-player__title">Find a Player</h1>
            </header>

            <div class="looking-for">
                <span class="looking-for__label">Looking for players for</span>
                <span class="looking-for__game"><?= e($game) ?></span>
            </div>

            <div class="player-list">
                <?php foreach ($players as $player) : ?>
                    <article class="player-card">
                        <div class="player-card__row">
                            <div class="avatar avatar--lg"><?= e($player['initials']) ?></div>
                            <div class="player-card__identity">
                                <h2 class="player-card__name"><?= e($player['name']) ?></h2>
                                <span class="player-card__prefers">Prefers <?= e($player['contact']) ?></span>
                            </div>
                        </div>
                        <div class="stat-row">
                            <div class="stat-tile">
                                <span class="stat-tile__label">Email</span>
                                <span class="stat-tile__value"><?= e($player['email']) ?></span>
                            </div>
                            <div class="stat-tile">
                                <span class="stat-tile__label">Cell</span>
                                <span class="stat-tile__value"><?= e($player['cell']) ?></span>
                            </div>
                        </div>
                        <div class="chip-row">
                            <?php foreach ($player['venues'] as $venue) : ?>
                                <span class="chip"><?= e($venue) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</body>

</html>