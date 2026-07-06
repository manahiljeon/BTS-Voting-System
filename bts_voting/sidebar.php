```php
<div class="sidebar">

    <h2>BTS ADMIN 💜</h2>

    <a href="admin.php">🏠 Dashboard</a>

    <a href="manage_users.php">👥 Manage Users</a>

    <a href="results.php">🗳️ Voting Results</a>

    <a href="logout.php">🚪 Logout</a>

</div>

<style>

.sidebar{
    width:250px;
    height:100vh;
    background:linear-gradient(to bottom,#1a0033,#4b0082);
    position:fixed;
    left:0;
    top:0;
    padding:20px;
    box-sizing:border-box;
}

.sidebar h2{
    color:#d483ff;
    text-align:center;
    border-bottom:2px solid #8a2be2;
    padding-bottom:10px;
    margin-bottom:25px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 15px;
    margin-bottom:10px;
    border-radius:10px;
    transition:0.3s;
    font-size:16px;
}

.sidebar a:hover{
    background:#8a2be2;
}

.sidebar a.active{
    background:#6a0dad;
    font-weight:bold;
}

</style>
```
