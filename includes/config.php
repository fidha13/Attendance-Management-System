<?php
$host = "localhost";
$user = "root";   // default MySQL user in XAMPP
$pass = "";       // leave empty (default password in XAMPP is blank)
$db   = "attendance_db";  // must be the name of the database you created

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
