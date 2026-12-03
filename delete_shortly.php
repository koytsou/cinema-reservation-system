<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: main.php");
    exit;
}

require 'db_connection.php';

if (isset($_GET['id'])) {
    $shortly_id = (int) $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM shortly WHERE id = ?");
    $stmt->bind_param("i", $shortly_id);
    if ($stmt->execute()) {
        header("Location: admin.php?shortly_deleted=1");
        exit;
    }
    echo "Σφάλμα κατά τη διαγραφή.";
}
