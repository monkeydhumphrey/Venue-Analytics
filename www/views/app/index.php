<?php

/**
 * @var string $page_title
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

        <section id="view-login">

            <header class="login-hero">
                <div class="login-hero__mark">BG</div>
                <h1 class="login-hero__name">Board Game Social &amp; Venue Tracker</h1>
                <p class="login-hero__sub">Member sign in</p>
            </header>

            <div class="login-card">

                <div class="method-toggle" role="group" aria-label="Sign in method">
                    <button type="button" class="method-toggle__option is-active">Email</button>
                    <button type="button" class="method-toggle__option">Cell Number</button>
                </div>

                <p class="login-card__error" id="login-error" hidden></p>

                <form class="login-form" id="login-form" novalidate>
                    <div class="login-form__field">
                        <label for="login-value">Email address</label>
                        <input id="login-value" name="login-value" type="text" placeholder="you@example.com" autocomplete="email">
                    </div>

                    <button type="submit" class="login-form__submit">Log In</button>
                </form>

                <p class="login-card__footnote">
                    Only existing members can sign in here — there's no sign-up on this page.
                </p>

            </div>

        </section>

        <section id="view-dashboard" class="dashboard" hidden>

            <header class="dashboard__topbar">
                <h1 class="dashboard__brand">Board Game Social &amp; Venue Tracker</h1>
                <button type="button" class="dashboard__logout" id="logout-button">Log Out</button>
            </header>

            <p id="log-play-confirmation" class="log-play-confirmation" hidden></p>

            <div class="profile-card" id="profile-card">
                <!-- Filled in by JS once /api/member responds. -->
            </div>

            <section class="wishlist">
                <h2 class="wishlist__heading">My Wishlist</h2>

                <div class="add-game">
                    <label for="add-game">Add a game</label>
                    <input id="add-game" type="text" placeholder="Start typing a title…">
                    <p class="add-game__hint">Matches appear once you've typed 3+ characters.</p>
                    <div id="add-game-results" class="add-game__results"></div>
                    <!-- Filled in by JS once /api/games responds. -->
                </div>

                <div id="wishlist-list">
                    <!-- Filled in by JS once /api/wishlist responds. -->
                </div>
            </section>

            <dialog id="log-a-play" class="log-dialog">
                <form id="log-play-form" class="log-dialog__form">
                    <div class="log-dialog__header">
                        <span class="log-dialog__title">Log a Play</span>
                        <button type="submit" value="close" class="log-dialog__close" aria-label="Close">×</button>
                    </div>

                    <input type="hidden" id="log-game-id">

                    <div class="log-dialog__field">
                        <label for="log-game">Game</label>
                        <input type="text" id="log-game" class="log-dialog__static" readonly>
                    </div>

                    <div class="log-dialog__field">
                        <label for="log-venue">Venue</label>
                        <select id="log-venue" class="log-dialog__static"></select>
                    </div>

                    <div class="log-dialog__field">
                        <label for="log-date">Date</label>
                        <input type="date" id="log-date" class="log-dialog__static">
                    </div>

                    <div class="log-dialog__players">
                        <span class="log-dialog__players-label">Players &amp; scores</span>

                        <div class="log-dialog__player-row">
                            <span id="log-player-you-name">You</span>
                            <input type="number" id="log-score-you" class="log-dialog__score">
                        </div>

                        <div id="log-player-rows">
                            <!-- Additional players get added here as rows. -->
                        </div>

                        <div class="log-dialog__add-player">
                            <select id="log-player-select" class="log-dialog__static"></select>
                            <button type="button" id="log-player-add" class="log-dialog__add-player-button">Add</button>
                        </div>
                    </div>

                    <div class="log-dialog__actions">
                        <button type="submit" value="cancel" class="log-dialog__cancel">Cancel</button>
                        <button type="submit" value="save" class="log-dialog__save">Save Play</button>
                    </div>

                    <p class="log-dialog__note">
                        Saved plays show a confirmation naming the winner — e.g. "Alexandra Chen won with 142 points."
                    </p>
                </form>
            </dialog>

        </section>

        <section id="view-find-player" class="find-player" hidden>

            <header class="find-player__header">
                <button type="button" class="find-player__back" id="find-player-back" aria-label="Back to Personal Dashboard">←</button>
                <h1 class="find-player__title">Find a Player</h1>
            </header>

            <div class="looking-for">
                <span class="looking-for__label">Looking for players for</span>
                <span class="looking-for__game" id="find-player-game"></span>
            </div>

            <div class="player-list" id="find-player-list">
                <!-- Wired up in WK-11. -->
            </div>

        </section>

    </div>

    <script type="module" src="/js/app.js"></script>
</body>

</html>