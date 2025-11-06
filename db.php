<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // WAMP default
$db   = 'reg_form';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
