<?php 
session_start();
include('db_connect.php'); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>BTS Voting - Login</title>
    <style>
        body { background-color: #f3e5f5; font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 40px; border-radius: 20px; border: 4px solid #7b1fa2; width: 350px; text-align: center; box-shadow: 0px 10px 25px rgba(123, 31, 162, 0.2); }
        h2 { color: #4a148c; margin-bottom: 20px; }
        input { width: 90%; padding: 12px; margin: 10px 0; border: 2px solid #e1bee7; border-radius: 10px; outline: none; }
        button { background-color: #7b1fa2; color: white; border: none; padding: 12px; border-radius: 25px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; }
        button:hover { background-color: #4a148c; transform: scale(1.02); }
        a { color: #7b1fa2; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>💜 Welcome Back 💜</h2>
        <form method="POST">
            <input type="text" name="v_id" placeholder="Enter Voter ID (Roll No)" required>
            <input type="password" name="pass" placeholder="Enter Password" required>
            <button type="submit" name="login">Login to Vote</button>
        </form>
        <p style="margin-top:15px;">New member? <a href="register.php">Register here</a></p>
    </div>
    <?php
if(isset($_POST['login'])){

    $voter_id = trim($_POST['v_id']);
    $password = $_POST['pass'];

    // 1. Pehle sirf Voter ID se user ko dhundna (prepared statement, SQL injection se bachne ke liye)
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE voter_id = ?");
    mysqli_stmt_bind_param($stmt, "s", $voter_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);

        // 2. Ab check karein ke kya password match hota hai
        if(password_verify($password, $data['password'])){
            $_SESSION['user_data'] = $data;
            $_SESSION['role'] = $data['role'];

            if($data['role'] == 'admin'){
                echo '<script>window.location="admin.php";</script>';
            } else {
                echo '<script>window.location="profile.php";</script>';
            }
        } else {
            // Password galat hone par
            echo '<script>alert("Password sahi nahi hai! 💜"); window.location="login.php";</script>';
        }
    } else {
        // Voter ID na milne par
        echo '<script>alert("User nahi mila! Register karein."); window.location="register.php";</script>';
    }

    mysqli_stmt_close($stmt);
}
?>
</body>
</HTML>