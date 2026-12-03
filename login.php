<?php
session_start();
require 'db_connection.php';

$email = trim($_POST['email'] ?? '');
$pw    = $_POST['pw'] ?? '';

// Prepared statement: protects against SQL injection
$stmt = $conn->prepare("SELECT u_id, fname, pw, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($pw, $user['pw'])) {
    session_regenerate_id(true);
    $_SESSION['user_name'] = $user['fname'];
    $_SESSION['user_id']   = $user['u_id'];
    $_SESSION['user_role'] = $user['role'];
    header('Location: main.php');
    exit;
}

header('Location: loginSite.php?status=error');
exit;
