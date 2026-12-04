<?php

/**
 * @var string $page_title
 * @var array $members 
 * @var string|null $selected_plan
 * @var string $selected_sort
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

    <form method="GET" action="/admin/members">
        <label>
            Plan:
            <select name="plan">
                <option value="" <?= e($selected_plan === null ? 'selected' : '') ?>>All</option>
                <option value="standard" <?= e($selected_plan === 'standard' ? 'selected' : '') ?>>Standard</option>
                <option value="premium" <?= e($selected_plan === 'premium' ? 'selected' : '') ?>>Premium</option>
            </select>
        </label>

        <button type="submit">Apply</button>
    </form>

    <p class="sort-links">
        Sort by name:
        <?php if ($selected_sort === 'ASC') { ?>
            <strong>A-Z</strong> |
            <a href="/admin/members?plan=<?= e($selected_plan ?? '') ?>&sort=DESC">Z-A</a>
        <?php } else { ?>
            <a href="/admin/members?plan=<?= e($selected_plan ?? '') ?>&sort=ASC">A-Z</a> |
            <strong>Z-A</strong>
        <?php } ?>
    </p>

    <nav>
        <ul>
            <li> <a href="/admin/dashboard">Dashboard</a></li>
            <li> <a href="/admin/venues">Venues</a></li>
            <li> <a href="/admin/logout">Log Out</a></li>
        </ul>
    </nav>

    <main>


        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Cell Phone</th>
                    <th>Plan</th>
                    <th>Enrolled On</th>
                    <th>Play Count</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $member) { ?>
                    <tr>
                        <td><?= e($member['full_name']) ?></td>
                        <td><?= e($member['email']) ?></td>
                        <td><?= e($member['cell_phone'] ?? 'Not Provided') ?></td>
                        <td><?= e($member['plan']) ?></td>
                        <td><?= e($member['enrolled_on']) ?></td>
                        <td><?= e($member['play_count']) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

    </main>

</body>

</html>