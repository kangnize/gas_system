<?php
$host = "localhost";
$user = "root";
$pass = "12Kazungu.";
$dbname = "naiza_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
