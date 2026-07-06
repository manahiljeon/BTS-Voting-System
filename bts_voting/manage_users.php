<?php
session_start();
include('db_connect.php');

// Admin Security Check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Delete User
if (isset($_GET['delete_id'])) {

    $id = intval($_GET['delete_id']);

    $delete = mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

    if ($delete) {
        header("Location: manage_users.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch Users
$users_query = mysqli_query($conn, "SELECT * FROM users WHERE role='user'");
?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Users | BTS Voting</title>

<style>

body{
    margin:0;
    padding:0;
    display:flex;
    background:#120129;
    font-family:Poppins,sans-serif;
    color:white;
}

/* Sidebar */

.sidebar{
    width:250px;
    height:100vh;
    background:linear-gradient(to bottom,#1a0033,#4b0082);
    position:fixed;
    left:0;
    top:0;
}

/* Main Content */

.main-content{
    margin-left:250px;
    width:100%;
    padding:30px;
}

/* Table */

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
    background:#1d0638;
}

table th{
    background:#8a2be2;
    color:white;
    padding:15px;
}

table td{
    padding:15px;
    border-bottom:1px solid #333;
    text-align:center;
}

/* User Image */

.user-img{
    width:60px;
    height:60px;
    border-radius:50%;
    object-fit:cover;
}

/* Delete Button */

.btn-delete{
    background:#e74c3c;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:8px;
}

.btn-delete:hover{
    background:#c0392b;
}

</style>

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<h2 style="color:#d483ff;">👥 Registered Voters</h2>

<hr>

<table>

<tr>

<th>Photo</th>
<th>Full Name</th>
<th>Voter ID</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php while($row=mysqli_fetch_assoc($users_query)){ ?>

<tr>

<td>

<?php
if(!empty($row['photo'])){
?>

<img src="uploads/<?php echo $row['photo']; ?>" class="user-img">

<?php
}else{
    echo "No Image";
}
?>

</td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['voter_id']; ?></td>

<td>

<?php

if($row['status']==1){

echo "<span style='color:#2ecc71;font-weight:bold;'>Voted</span>";

}else{

echo "<span style='color:#f39c12;font-weight:bold;'>Not Voted</span>";

}

?>

</td>

<td>

<a class="btn-delete"
href="manage_users.php?delete_id=<?php echo $row['id'];?>"
onclick="return confirm('Delete this user?')">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>