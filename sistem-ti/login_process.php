<?php
include 'config.php';

$nip      = trim($_POST['nip']);
$password = trim($_POST['password']);
$captcha  = trim($_POST['captcha_input']);

if ($captcha !== $_SESSION['captcha']) {
    header("Location: index.php?error=captcha");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM users WHERE nip='$nip'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['nip'] = $user['nip'];
    header("Location: landing.php");
    exit;
} else {
    header("Location: index.php?error=login");
    exit;
}