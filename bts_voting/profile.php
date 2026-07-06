
<?php
session_start();
include('db_connect.php');

// 1. Check karein ke user login hai ya nahi
if(!isset($_SESSION['user_data'])){
    header("location: login.php");
    exit();
}

// 2. Session se user ka data nikalna
$user = $_SESSION['user_data'];
$status = ($user['status'] == 0) ? '<b style="color: #ff4d4d;">Not Voted</b>' : '<b style="color: #2ecc71;">Voted</b>';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile | BTS Voting System</title>
    <style>
        body {
            background-color: #120129;
            color: white;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .profile-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            text-align: center;
            width: 350px;
            border: 1px solid rgba(212, 131, 255, 0.2);
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid #d483ff;
            margin-bottom: 15px;
            object-fit: cover;
        }
        h2 { color: #d483ff; margin: 10px 0; }
        .info { margin: 15px 0; font-size: 16px; }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 25px;
            background: #6c5ce7;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: 0.3s;
        }
        .back-btn:hover { background: #d483ff; }
    </style>
</head>
<body>

    <div class="profile-card">
        <img src="uploads/<?php echo $user['photo']; ?>" class="profile-img" alt="Profile Photo">
        
        <h2><?php echo $user['full_name']; ?></h2>
        
        <div class="info">
            <p><strong>Voter ID:</strong> <?php echo $user['voter_id']; ?></p>
            <p><strong>Status:</strong> <?php echo $status; ?></p>
        </div>

        <a href="dashboard.php" class="back-btn">Go to Voting Page</a>
        <br>
        <a href="logout.php" style="color: #aaa; font-size: 12px; text-decoration: none; display: block; margin-top: 15px;">Logout</a>
    </div>

</body>
</html>