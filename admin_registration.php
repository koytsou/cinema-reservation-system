<?php
session_start();

// Only an existing admin can create another admin account
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: main.php');
    exit;
}

require 'db_connection.php';

$fname = trim($_POST['fname'] ?? '');
$lname = trim($_POST['lname'] ?? '');
$email = trim($_POST['email'] ?? '');
$tel   = trim($_POST['tel'] ?? '');
$pw    = $_POST['pw'] ?? '';
$role  = 'admin';

if ($fname === '' || $lname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) {
    header('Location: registerAdminSite.php?status=error');
    exit;
}

$hash = password_hash($pw, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (fname, lname, email, pw, tel, role) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $fname, $lname, $email, $hash, $tel, $role);

header('Location: registerAdminSite.php?status=' . ($stmt->execute() ? 'success' : 'error'));
exit;
