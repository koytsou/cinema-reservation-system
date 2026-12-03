<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: main.php");
    exit;
}

require 'db_connection.php';

if (isset($_GET['id'])) {
    $movie_id = (int) $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->bind_param("i", $movie_id);
    if ($stmt->execute()) {
        header("Location: admin.php?deleted=1");
        exit;
    }
    echo "Σφάλμα κατά τη διαγραφή.";
}
