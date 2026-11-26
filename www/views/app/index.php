<?php

/**
 * This is a PHPDoc comment. It's very similar to the Javadoc comment
 * blocks you've encountered in prog 2 and 3.
 *
 * The following annotation (@var) is here to stop Intelephense from
 * complaining that the variable $framework_pieces used in the foreach
 * loop down below doesn't exist. Remove the line and see what happens!
 *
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

        <header class="login-hero">
            <div class="login-hero__mark">BG</div>
            <p class="login-hero__name">Board Game Social &amp; Venue Tracker</p>
            <p class="login-hero__sub">Member sign in</p>
        </header>

        <main class="login-card">

            <div class="method-toggle" role="group" aria-label="Sign in method">
                <button type="button" class="method-toggle__option is-active">Email</button>
                <button type="button" class="method-toggle__option">Cell Number</button>
            </div>

            <form class="login-form" novalidate>
                <div class="login-form__field">
                    <label for="login-value">Email address</label>
                    <input id="login-value" name="login-value" type="email" placeholder="you@example.com" autocomplete="email">
                </div>

                <button type="submit" class="login-form__submit">Log In</button>
            </form>

            <p class="login-card__footnote">
                Only existing members can sign in here — there's no sign-up on this page.
            </p>

        </main>

    </div>
</body>

</html>