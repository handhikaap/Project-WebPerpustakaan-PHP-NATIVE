<?php
session_start();
require_once 'functions.php';

$auth = new Auth();
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $result = $auth->register($username, $password);
        if ($result === true) {
            header("Location: ../frontend/login.php");
            exit();
        } else {
            $message = $result;
        }
    } else {
        $message = "Username dan password tidak boleh kosong.";
    }
}
?>