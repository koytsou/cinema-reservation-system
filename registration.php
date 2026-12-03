<?php
require 'db_connection.php';

$fname = trim($_POST['fname'] ?? '');
$lname = trim($_POST['lname'] ?? '');
$email = trim($_POST['email'] ?? '');
$tel   = trim($_POST['tel'] ?? '');
$pw    = $_POST['pw'] ?? '';

if ($fname === '' || $lname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 6) {
    header('Location: registerSite.php?status=error');
    exit;
}

// Passwords are stored as bcrypt hashes, never in plain text
$hash = password_hash($pw, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (fname, lname, email, pw, tel) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $fname, $lname, $email, $hash, $tel);

header('Location: registerSite.php?status=' . ($stmt->execute() ? 'success' : 'error'));
exit;
