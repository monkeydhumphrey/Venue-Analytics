<?php
/**
 * @var string $page_title
 * @var array $grouped_venues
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
    <h1><?=e($page_title)?></h1>

    <nav>
        <ul>
            <li><a href="/admin/dashboard">Dashboard</a></li>
            <li><a href="/admin/members">Members</a></li>
            <li><a href="/admin">Log Out</a></li>
        </ul>
    </nav>

    <main>
        <?php foreach ($grouped_venues as $province => $venues) { ?>
            <h2><?=e($province)?></h2>

            <ul>
                <?php foreach ($venues as $venue) { ?>
                    <li>
                        <details>
                            <summary><?=e($venue['name_location']) ?></summary>

                            <?php if (empty($venue['featured_games'])) { ?>
                                <p>No Featured Games.</p>
                            <?php } else { ?>
                                <ul>
                                    <?php foreach ($venue['featured_games'] as $game) { ?>
                                        <li> <?=e($game) ?></li>
                                    <?php } ?>
                                </ul>
                            <?php } ?>
                        </details>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </main>
    
</body>
</html>