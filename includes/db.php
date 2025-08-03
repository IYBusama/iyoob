<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "wedding_workshop"; // Make sure this is your correct DB name

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
