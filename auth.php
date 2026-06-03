<?php

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();

if (
    !isset($_SESSION['admin']) ||
    $_SESSION['admin'] !== true
) {

    header("Location: verify.php");
    exit;
}

if (
    !isset($_SESSION['login_time']) ||
    time() - $_SESSION['login_time'] > 3600
) {

    session_destroy();

    header("Location: verify.php");
    exit;
}