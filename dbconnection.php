<?php
$host = "localhost";
$user = "root";
$pass = "";
// FIX: Changed database name to match your actual database: 'prac10-login'
$db   = "prac10-login";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
