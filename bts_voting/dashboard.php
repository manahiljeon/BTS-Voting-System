<?php
session_start();
include('db_connect.php');

// User login check
if(!isset($_SESSION['user_data'])){
    header("location: login.php");
    exit();
}

$user = $_SESSION['user_data'];

// Candidates (BTS Members) ka data nikalna
$candidates_query = mysqli_query($conn, "SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Voting Dashboard | BTS</title>
    <style>
        body { background-color: #120129; color: white; font-family: 'Poppins', sans-serif; text-align: center; }
        .header { background: #4b0082; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .candidate-card { 
            background: rgba(255,255,255,0.05); 
            display: inline-block; 
            width: 250px; 
            margin: 15px; 
            padding: 15px; 
            border-radius: 15px; 
            border: 1px solid #d483ff;
        }
        .candidate-img { width: 100%; height: 250px; border-radius: 10px; object-fit: cover; }
        .vote-btn { background: #6c5ce7; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        .voted-btn { background: #2ecc71; color: white; border: none; padding: 10px 20px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="header">
    <div style="display: flex; align-items: center;">
        <img src="uploads/<?php echo $user['photo']; ?>" style="width: 50px; height: 50px; border-radius: 50%; margin-right: 15px;">
        <span>Welcome, <b><?php echo $user['full_name']; ?></b></span>
    </div>
    <a href="logout.php" style="color: white; text-decoration: none; background: #ff4d4d; padding: 5px 15px; border-radius: 5px;">Logout</a>
</div>

<h2>Cast Your Vote for BTS! 💜</h2>
 <div class="container">
    <?php while($row = mysqli_fetch_array($candidates_query)) { ?>
        <div class="candidate-card">
            <img src="uploads/<?php echo $row['photo']; ?>" class="candidate-img">
            <h3><?php echo $row['name']; ?></h3>
            <p>Votes: <b><?php echo $row['votes']; ?></b></p>

            <form action="vote.php" method="POST">
                <input type="hidden" name="candidate_id" value="<?php echo $row['id']; ?>">
                
                <?php if($user['status'] == 0) { ?>
                    <button type="submit" name="vote_btn" class="vote-btn">Vote 💜</button>
                <?php } else { ?>
                    <button class="voted-btn" disabled style="background: #2ecc71;">Voted ✅</button>
                <?php } ?>
            </form>
        </div>
    <?php } ?>
</div>
</body>
</html>
