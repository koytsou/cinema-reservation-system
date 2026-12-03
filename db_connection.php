<?php
// Database connection shared by all pages.
// Override the defaults with environment variables in production.
$host     = getenv('CINEMA_DB_HOST') ?: 'localhost';
$username = getenv('CINEMA_DB_USER') ?: 'root';
$password = getenv('CINEMA_DB_PASS') ?: '';
$dbname   = getenv('CINEMA_DB_NAME') ?: 'cinema';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
