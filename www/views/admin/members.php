<?php
/**
 * @var string $page_title
 * @var array $members 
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
                <li> <a href="/admin/dashboard">Dashboard</a></li>
                <li> <a href="/admin/venues">Venues</a></li>
                <li> <a href="/admin">Log Out</a></li>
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