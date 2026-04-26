<?php
session_start();
require_once 'functions.php';

$auth = new Auth();
$message = '';

// Jika sudah login, redirect ke index
if ($auth->isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $result = $auth->login($username, $password);
        if ($result === true) {
            header("Location: dashboard.php");
            exit;
        } else {
            $message = $result;
        }
    } else {
        $message = "Username dan password tidak boleh kosong.";
    }
}
?>