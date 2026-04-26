<?php
// logout.php
session_start();
require_once '../backend/functions.php';

$auth = new Auth();
$auth->logout();
?>