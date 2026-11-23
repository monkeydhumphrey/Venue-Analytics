<?php

/**
 * @var string $page_title
 * @var array $grouped_venues
 * @var array $all_games
 *
 */
?>

<!DOCTYPE html>
<html lang="en">

<?php view("partials/document-head", [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
]); ?>

<body>
    <h1><?= e($page_title) ?></h1>

    <nav>
        <ul>
            <li><a href="/admin/dashboard">Dashboard</a></li>
            <li><a href="/admin/members">Members</a></li>
            <li><a href="/admin/logout">Log Out</a></li>
        </ul>
    </nav>

    <main>
        <?php foreach ($grouped_venues as $province => $venues) { ?>
            <h2><?= e($province) ?></h2>

            <ul>
                <?php foreach ($venues as $venue) { ?>
                    <li>
                        <details>
                            <summary><?= e($venue['name_location']) ?></summary>

                            <?php if (empty($venue['featured_games'])) { ?>
                                <p>No Featured Games.</p>
                            <?php } else { ?>
                                <ul>
                                    <?php foreach ($venue['featured_games'] as $game) { ?>
                                        <li>
                                            <?= e($game['title']) ?>
                                            <a href="/admin/venues/<?= e($venue['id']) ?>/featured/<?= e($game['id']) ?>/remove">Remove</a>
                                        </li>
                                    <?php } ?>
                                </ul>
                            <?php } ?>

                            <?php if (count($venue['featured_games']) < 3) { ?>
                                <form method="POST" action="/admin/venues/<?= e($venue['id']) ?>/featured">
                                    <label>
                                        Add a featured game:
                                        <select name="game_id" required>
                                            <option value="" disabled selected>Select a game&hellip;</option>

                                            <?php foreach ($all_games as $game) { ?>
                                                <option value="<?= e($game['id']) ?>"><?= e($game['title']) ?></option>
                                            <?php } ?>
                                        </select>
                                    </label>
                                    <button type="submit">Add</button>
                                </form>
                            <?php } ?>
                        </details>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </main>

</body>

</html>