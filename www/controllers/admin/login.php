<?php

require path_to('queries/DatabaseQueries.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $queries = new DatabaseQueries();
    $administrator = $queries->find_administrator_by_email($email);

    if ($administrator && password_verify($password, $administrator['digest'])) {

        $_SESSION['authorized'] = true;
        $_SESSION['administrator_id'] = $administrator['id'];
        $_SESSION['previous_login_at'] = $administrator['current_login_at'];

        $queries->record_administrator_login($administrator['id']);

        setcookie('previous_login_shown', '', time() - 3600, '/');

        redirect('/admin/dashboard');
    }

    $_SESSION['login_error'] = "Incorrect email or password.";
    $_SESSION['login_email'] = $email;

    redirect('/admin');
}

$error = $_SESSION['login_error'] ?? null;
$email = $_SESSION['login_email'] ?? '';

unset($_SESSION['login_error']);
unset($_SESSION['login_email']);

view("admin/login", [
    'page_title' => "Administrator Login",
    'error' => $error,
    'email' => $email,
]);