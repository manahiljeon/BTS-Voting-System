<?php
// Database connection variables
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "bts_voting_system";

// Connection create karna
$conn = mysqli_connect($host, $user, $pass, $db_name);

// Check karna
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>