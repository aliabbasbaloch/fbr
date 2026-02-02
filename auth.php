<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$validUsername = 'aliabbascs';
$validPassword = 'bscsaliabbas';

if ($username === $validUsername && $password === $validPassword) {
    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['login_time'] = time();
    
    header('Location: index.php');
    exit;
} else {
    $_SESSION['login_error'] = 'Invalid username or password';
    header('Location: login.php');
    exit;
}
