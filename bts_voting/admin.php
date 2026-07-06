<?php
session_start();
include('db_connect.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit();
}

// Candidates Votes
$jk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT votes FROM candidates WHERE name='Jungkook'"))['votes'];
$v = mysqli_fetch_assoc(mysqli_query($conn, "SELECT votes FROM candidates WHERE name='V (Taehyung)'"))['votes'];
$jimin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT votes FROM candidates WHERE name='Jimin'"))['votes'];
$jin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT votes FROM candidates WHERE name='Jin'"))['votes'];
$rm = mysqli_fetch_assoc(mysqli_query($conn, "SELECT votes FROM candidates WHERE name='RM'"))['votes'];
$suga = mysqli_fetch_assoc(mysqli_query($conn, "SELECT votes FROM candidates WHERE name='Suga'"))['votes'];
$jhope = mysqli_fetch_assoc(mysqli_query($conn, "SELECT votes FROM candidates WHERE name='J-Hope'"))['votes'];

$totalVotes = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(votes) as total FROM candidates"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

<style>

body{
    margin:0;
    font-family:Poppins,sans-serif;
    background:#120129;
    color:white;
}

.sidebar{
    width:250px;
    height:100vh;
    background:linear-gradient(to bottom,#1a0033,#4b0082);
    position:fixed;
    left:0;
    top:0;
    padding:20px;
}

.sidebar h2{
    text-align:center;
    color:#d483ff;
    border-bottom:2px solid #8a2be2;
    padding-bottom:10px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px;
    margin-top:10px;
    border-radius:10px;
    transition:.3s;
}

.sidebar a:hover{
    background:#8a2be2;
}

.main-content{
    margin-left:270px;
    padding:30px;
}

.stat-card{
    width:300px;
    padding:20px;
    border-radius:20px;
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(10px);
    box-shadow:0 0 15px rgba(138,43,226,.5);
}

.stat-card h3{
    color:#d483ff;
}

.stat-card p{
    font-size:40px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>BTS ADMIN</h2>

<a href="admin.php">🏠 Dashboard</a>

<a href="manage_users.php">👥 Manage Users</a>

<a href="results.php">🗳️ Voting Results</a>

<a href="logout.php">🚪 Logout</a>

</div>

<div class="main-content">

<h1>Welcome Back Admin 💜</h1>

<div class="stat-card">

<h3>Total Votes</h3>

<p><?php echo $totalVotes['total']; ?></p>

<small>Total votes received from all candidates.</small>

</div>

<br><br>

<div id="piechart" style="width:100%;height:500px;"></div>

</div>

<script>

google.charts.load('current',{'packages':['corechart']});

google.charts.setOnLoadCallback(drawChart);

function drawChart(){

var data=google.visualization.arrayToDataTable([

['Member','Votes'],

['Jungkook',<?php echo $jk;?>],

['V',<?php echo $v;?>],

['Jimin',<?php echo $jimin;?>],

['Jin',<?php echo $jin;?>],

['RM',<?php echo $rm;?>],

['Suga',<?php echo $suga;?>],

['J-Hope',<?php echo $jhope;?>]

]);

var options={

title:'Live BTS Voting',

backgroundColor:'transparent',

legend:{textStyle:{color:'white'}},

titleTextStyle:{color:'white'},

pieHole:.4,

colors:['#8e44ad','#6c5ce7','#a29bfe','#d483ff','#4b0082','#9b59b6','#5b2c91']

};

var chart=new google.visualization.PieChart(document.getElementById('piechart'));

chart.draw(data,options);

}

</script>

</body>

</html>