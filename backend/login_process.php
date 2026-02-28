<?php
session_start();
require '../config/db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$users = $db->users;

$user = $users->findOne(['email' => $email]);

if (!$user) {
    die("Invalid email");
}

if (!password_verify($password, $user['password'])) {
    die("Invalid password");
}

$_SESSION['user'] = $user['name'];

header("Location: /fruitsWeb/public/dashboard.php");
exit();
?>