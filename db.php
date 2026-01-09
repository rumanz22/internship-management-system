<?php
$host = "localhost";
$user = "root";
$password = "mmm";           // your MySQL password
$database = "internship_database";  // updated database name

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>


