<?php 
include('db_connect.php'); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>BTS Voting Results</title>
    <style>
        body { background-color: #f3e5f5; font-family: 'Poppins', sans-serif; text-align: center; padding: 40px; }
        .results-container { background: white; max-width: 600px; margin: auto; padding: 30px; border-radius: 20px; border: 4px solid #7b1fa2; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #4a148c; }
        .member-row { margin-bottom: 20px; text-align: left; }
        .bar-bg { background: #e1bee7; border-radius: 10px; height: 25px; width: 100%; margin-top: 5px; overflow: hidden; }
        .bar-fill { background: #7b1fa2; height: 100%; color: white; text-align: right; padding-right: 10px; font-size: 14px; line-height: 25px; }
        .back-btn { display: inline-block; margin-top: 20px; color: #7b1fa2; text-decoration: none; font-weight: bold; }
    </style>
        <meta http-equiv="refresh" content="5">
</head>
<body>

    <div class="results-container">
        <h2>💜 Live Voting Results 💜</h2>
        <hr>
        <?php
        $total_res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(votes) as total FROM candidates"));
        $total_votes = $total_res['total'] > 0 ? $total_res['total'] : 1;

        $query = mysqli_query($conn, "SELECT * FROM candidates ORDER BY votes DESC");
        while($row = mysqli_fetch_assoc($query)){
            $percent = round(($row['votes'] / $total_votes) * 100);
            ?>
            <div class="member-row">
                <strong><?php echo $row['name']; ?></strong> (<?php echo $row['votes']; ?> votes)
                <div class="bar-bg">
                    <div class="bar-fill" style="width: <?php echo $percent; ?>%;"><?php echo $percent; ?>%</div>
                </div>
            </div>
        <?php } ?>
        <a href="vote.php" class="back-btn">← Go Back to Voting</a>
    </div>

</body>
</html>