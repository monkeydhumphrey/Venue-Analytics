<!DOCTYPE html>
<html lang="en">

<?php view("partials/document-head", [
    'page_title' => $page_title,
    'stylesheet' => '/styles/admin.css',
]); ?>



<body class="login-page">
    <div class="login-card">
        <div class="login-form">
            <h1><?= e($page_title) ?></h1>

            <?php if ($error): ?>
                <p class="error"><?= e($error) ?></p>
            <?php endif; ?>


            <form method="post" action="/admin" novalidate>
                <div>
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" value="<?= e($email) ?>">
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>


</html>