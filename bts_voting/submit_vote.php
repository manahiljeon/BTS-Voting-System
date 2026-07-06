<?php
session_start();
include('db_connect.php');

$user_id = $_SESSION['user_data']['id'];
$candidate_id = $_POST['candidate_id'];

// 1. Candidate ka vote count barhayein
mysqli_query($conn, "UPDATE candidates SET votes = votes + 1 WHERE id = '$candidate_id'");

// 2. User ka status 1 (voted) kar dein
mysqli_query($conn, "UPDATE users SET status = 1 WHERE id = '$user_id'");

// 3. Session ko bhi update kar dein taaki page refresh ho sake
$_SESSION['user_data']['status'] = 1;

header("Location: vote.php");
exit();
?>