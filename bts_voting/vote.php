<?php
session_start();
include('db_connect.php');

$user = $_SESSION['user_data'];
$user_id = (int) $user['id'];

// Check current user status (prepared statement, SQL injection se bachne ke liye)
$stmt = mysqli_prepare($conn, "SELECT status FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$check_user = mysqli_stmt_get_result($stmt);
$user_status = mysqli_fetch_assoc($check_user);
mysqli_stmt_close($stmt);

// Fetch candidates
$candidates = mysqli_query($conn, "SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Voting Page</title>

    <style>

        body{
            font-family: Arial;
            background:#f3e5f5;
            margin:0;
            padding:20px;
        }

        .candidate-card{
            width:220px;
            background:white;
            border:2px solid #7b1fa2;
            border-radius:15px;
            padding:15px;
            text-align:center;
            display:inline-block;
            margin:10px;
            vertical-align:top;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        .img-box{
            width:100%;
            height:180px;
            overflow:hidden;
            border-radius:12px;
            border:2px solid #e1bee7;
        }

        .candidate-img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }

        .vote-btn{
            background:#7b1fa2;
            color:white;
            border:none;
            padding:10px;
            border-radius:20px;
            width:100%;
            cursor:pointer;
        }

        .vote-btn:disabled{
            background:#aaa;
        }

    </style>

</head>

<body>

<?php while($row = mysqli_fetch_array($candidates)) { ?>

    <div class="candidate-card">

        <div class="img-box">
            <img src="uploads/<?php echo $row['photo']; ?>" class="candidate-img">
        </div>

        <h3><?php echo $row['name']; ?></h3>
        <p>Votes: <?php echo $row['votes']; ?></p>

        <?php if($user_status['status'] == 0) { ?>
            <form action="submit_vote.php" method="POST">
                <input type="hidden" name="candidate_id" value="<?php echo $row['id']; ?>">
                <button type="submit" class="vote-btn">Vote</button>
            </form>
        <?php } else { ?>
            <button class="vote-btn" disabled>Already Voted</button>
        <?php } ?>

    </div>

<?php } ?>

</body>
</html>