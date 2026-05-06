<?php
// config.php — Copy this file to config.php and fill in your own credentials.
// DO NOT push config.php to GitHub. It is listed in .gitignore.

$databaseHost = 'localhost';        // Your DB host (usually localhost)
$databaseUser = 'root';             // Your DB username
$databasePass = '';                 // Your DB password
$databaseName = 'vehicalsolution-php-main'; // Your DB name

$conn = new mysqli($databaseHost, $databaseUser, $databasePass, $databaseName);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
