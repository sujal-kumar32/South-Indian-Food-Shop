<?php
// includes/db.php
$host = 'localhost';
$user = 'root';
$pass = ''; // XAMPP default; change if you set a password
$dbname = 'south_food_vendor';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
