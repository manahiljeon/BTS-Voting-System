<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>BTS Voting - Join Army</title>
    <style>
        body { background-color: #f3e5f5; font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .reg-box { background: white; padding: 40px; border-radius: 20px; border: 4px solid #7b1fa2; width: 350px; text-align: center; box-shadow: 0px 10px 25px rgba(123, 31, 162, 0.2); }
        h2 { color: #4a148c; margin-bottom: 20px; }
        input { width: 90%; padding: 12px; margin: 10px 0; border: 2px solid #e1bee7; border-radius: 10px; outline: none; }
        input:focus { border-color: #7b1fa2; }
        button { background-color: #7b1fa2; color: white; border: none; padding: 12px; border-radius: 25px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; margin-top: 10px; }
        button:hover { background-color: #4a148c; transform: scale(1.02); }
        p { color: #6a1b9a; margin-top: 15px; }
        a { color: #7b1fa2; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="reg-box">
        <h2>💜 Join the Army 💜</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="voter_id" placeholder="Voter ID (e.g. Uni Roll No)" required>
            <input type="password" name="pass" placeholder="Create Password" required>
            <button type="submit" name="register">Register Now</button>
        </form>
        <p>Already a member? <a href="login.php">Login here</a></p>
    </div>

    <?php
    if(isset($_POST['register'])){
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $v_id = mysqli_real_escape_string($conn, $_POST['voter_id']);
        $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT); // Secure Password

        // Check if ID already exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE voter_id='$v_id'");
        if(mysqli_num_rows($check) > 0){
            echo "<script>alert('This Voter ID is already registered!');</script>";
        } else {
            $query = "INSERT INTO users (full_name, voter_id, password) VALUES ('$name', '$v_id', '$pass')";
            if(mysqli_query($conn, $query)){
                echo "<script>alert('Account Created Successfully!'); window.location='login.php';</script>";
            } else {
                echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
            }
        }
    }
    ?>
</body>
</html>