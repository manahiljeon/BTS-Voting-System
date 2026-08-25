<?php
session_start();
include('db_connect.php');

if(!isset($_SESSION['user_data'])){
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_data']['id'];
$candidate_id = (int) ($_POST['candidate_id'] ?? 0);

// Server side par dobara check ke user ne pehle se vote nahi kiya
// (sirf UI se button chhupana kaafi nahi, koi bhi seedha is file pe POST kar sakta hai)
$checkStmt = mysqli_prepare($conn, "SELECT status FROM users WHERE id = ?");
mysqli_stmt_bind_param($checkStmt, "i", $user_id);
mysqli_stmt_execute($checkStmt);
$checkResult = mysqli_stmt_get_result($checkStmt);
$currentUser = mysqli_fetch_assoc($checkResult);
mysqli_stmt_close($checkStmt);

if($currentUser && $currentUser['status'] == 0 && $candidate_id > 0){

    // 1. Candidate ka vote count barhayein (prepared statement)
    $voteStmt = mysqli_prepare($conn, "UPDATE candidates SET votes = votes + 1 WHERE id = ?");
    mysqli_stmt_bind_param($voteStmt, "i", $candidate_id);
    mysqli_stmt_execute($voteStmt);
    mysqli_stmt_close($voteStmt);

    // 2. User ka status 1 (voted) kar dein — "AND status = 0" isliye taake
    //    do request ek saath aayein to bhi sirf ek vote count ho
    $statusStmt = mysqli_prepare($conn, "UPDATE users SET status = 1 WHERE id = ? AND status = 0");
    mysqli_stmt_bind_param($statusStmt, "i", $user_id);
    mysqli_stmt_execute($statusStmt);
    mysqli_stmt_close($statusStmt);

    // 3. Session ko bhi update kar dein taaki page refresh ho sake
    $_SESSION['user_data']['status'] = 1;
}

header("Location: vote.php");
exit();
?>
