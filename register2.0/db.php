<?php
$host = "localhost";
$user = "root"; // replace with your DB username
$pass = "";     // replace with your DB password
$dbname = "sample"; // updated database name

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
