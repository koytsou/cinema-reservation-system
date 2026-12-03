<?php
session_start();

// Admins only
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Δεν έχετε δικαίωμα πρόσβασης σε αυτήν τη σελίδα.");
}

require 'db_connection.php';

$title       = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$category    = trim($_POST['category'] ?? '');
$trailer     = trim($_POST['trailer'] ?? '');

// Uploaded images are stored as binary data (BLOB)
function uploaded_image(string $field): ?string {
    if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
        return file_get_contents($_FILES[$field]['tmp_name']);
    }
    return null;
}
$image_url = uploaded_image('image_url');
$rating    = uploaded_image('rating');

$stmt = $conn->prepare("INSERT INTO shortly (title, description, image_url, rating, category, trailer) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $title, $description, $image_url, $rating, $category, $trailer);

header("Location: admin.php?" . ($stmt->execute() ? "status=success" : "status=error"));
exit;
