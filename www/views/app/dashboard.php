<?php

/**
 * @var string   $page_title
 * @var array    $member
 * @var array    $preferred_venues
 * @var iterable $wishlist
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
        <div class="dashboard">

            <header class="dashboard__topbar">
                <h1 class="dashboard__brand">Board Game Social &amp; Venue Tracker</h1>
                <a href="/" class="dashboard__logout">Log Out</a>
            </header>

            <div class="profile-card">
                <div class="profile-card__row">
                    <div class="avatar"><?= e($member['initials']) ?></div>
                    <div class="profile-card__identity">
                        <span class="profile-card__name"><?= e($member['name']) ?></span>
                        <span class="plan-badge"><?= e($member['plan']) ?></span>
                    </div>
                </div>
                <p class="profile-card__contact">
                    <?= e($member['email']) ?><br>
                    <?= e($member['cell']) ?>
                </p>
                <div class="profile-card__venues">
                    <span class="profile-card__venues-label">Preferred Venues</span>
                    <div class="chip-row">
                        <?php foreach ($preferred_venues as $venue) : ?>
                            <span class="chip"><?= e($venue) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <section class="wishlist">
                <h2 class="wishlist__heading">My Wishlist</h2>

                <div class="add-game">
                    <label for="add-game">Add a game</label>
                    <input id="add-game" type="text" placeholder="Start typing a title…">
                    <p class="add-game__hint">Matches appear once you've typed 3+ characters.</p>
                </div>

                <?php foreach ($wishlist as $item) : ?>
                    <article class="wishlist-card">
                        <div class="wishlist-card__top">
                            <h3 class="wishlist-card__title"><?= e($item['title']) ?></h3>
                            <button type="button" class="wishlist-card__remove" aria-label="Remove <?= e($item['title']) ?> from wishlist">×</button>
                        </div>
                        <div class="wishlist-card__meta">
                            <span>~<?= e($item['play_time']) ?> min</span>
                            <span><?= e($item['players']) ?> players</span>
                        </div>
                        <p class="wishlist-card__venue <?= e($item['venue_is_featured'] ? 'is-featured' : 'is-unfeatured' )?>">
                            <?= e($item['venue_text']) ?>
                        </p>
                        <a href="/find-a-player" class="wishlist-card__find">Find a Player →</a>
                    </article>
                <?php endforeach; ?>
            </section>

            <button type="button" class="log-play-trigger">
                Log a Play
            </button>

            <dialog id="log-a-play" class="log-dialog">
                <form method="dialog" class="log-dialog__form">
                    <div class="log-dialog__header">
                        <span class="log-dialog__title">Log a Play</span>
                        <button type="submit" class="log-dialog__close" aria-label="Close">×</button>
                    </div>

                    <div class="log-dialog__field">
                        <label for="log-game">Game</label>
                        <input type="text" id="log-game" class="log-dialog__static" value="Catan" readonly>
                    </div>

                    <div class="log-dialog__field">
                        <label for="log-venue">Venue</label>
                        <input type="text" id="log-venue" class="log-dialog__static" value="The Gilded Meeple Cafe" readonly>
                    </div>

                    <div class="log-dialog__field">
                        <label for="log-date">Date</label>
                        <input type="text" id="log-date" class="log-dialog__static" value="2026-11-26" readonly>
                    </div>

                    <div class="log-dialog__players">
                        <span class="log-dialog__players-label">Players &amp; scores</span>
                        <div class="log-dialog__player-row">
                            <span>Alexandra Chen (you)</span>
                            <input type="number" value="142" class="log-dialog__score">
                        </div>
                        <div class="log-dialog__player-row">
                            <span>Jordan Blake</span>
                            <input type="number" value="118" class="log-dialog__score">
                        </div>
                    </div>

                    <div class="log-dialog__actions">
                        <button type="submit" class="log-dialog__cancel">Cancel</button>
                        <button type="submit" class="log-dialog__save">Save Play</button>
                    </div>

                    <p class="log-dialog__note">
                        Saved plays show a confirmation naming the winner — e.g. "Alexandra Chen won with 142 points."
                    </p>
                </form>
            </dialog>

        </div>
    </div>
</body>

</html>
