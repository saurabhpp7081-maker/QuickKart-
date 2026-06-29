<?php

$host = "localhost";
$user = "root";
$pass = "Admin@123";
$dbname = "zepto_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// echo "Database Connected Successfully";
?>