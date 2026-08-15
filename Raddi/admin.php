<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.html");
exit();
}
include "database.php";
$total=mysqli_query($conn,"SELECT COUNT(*) as total FROM pickup_requests");
$total_data=mysqli_fetch_assoc($total);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>RADDI Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
}

body{
display:flex;
background:#f4f6f9;
}

/* Sidebar */

.sidebar{
width:230px;
height:100vh;
background:white;
padding:25px;
border-right:1px solid #eee;
}

.logo{
font-size:22px;
font-weight:600;
color:#2e7d32;
margin-bottom:30px;
}

.sidebar a{
display:block;
margin:12px 0;
text-decoration:none;
color:#333;
font-weight:500;
}

.sidebar a:hover{
color:#2e7d32;
}

/* Main */

.main{
flex:1;
padding:30px;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.back-btn{
background:#2e7d32;
color:white;
border:none;
padding:8px 14px;
border-radius:6px;
cursor:pointer;
}

.back-btn:hover{
background:#1b5e20;
}

/* Cards */

.cards{
display:flex;
gap:20px;
margin-bottom:30px;
}

.card{
flex:1;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.card h3{
font-size:14px;
color:#777;
}

.card h2{
margin-top:10px;
color:#2e7d32;
}

/* Table */

table{
width:100%;
background:white;
border-radius:10px;
border-collapse:collapse;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
overflow:hidden;
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}

th{
background:#2e7d32;
color:white;
}

.delete-btn{
background:#e53935;
color:white;
border:none;
padding:6px 10px;
border-radius:5px;
cursor:pointer;
}

.delete-btn:hover{
background:#c62828;
}

</style>
</head>

<body>

<div class="sidebar">

<div class="logo">RADDI</div>

<a href="#">Dashboard</a>
<a href="#">Pickup Requests</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<div class="header">
<h1>Dashboard</h1>

<button onclick="window.location.href='index.php'" class="back-btn">
⬅ Back 
</button>
</div>

<div class="cards">

<div class="card">
<h3>Total Pickup Requests</h3>
<h2><?php echo $total_data['total']; ?></h2>
</div>

<div class="card">
<h3>Total Earnings</h3>
<h2>₹0</h2>
</div>

<div class="card">
<h3>Pending Pickups</h3>
<h2><?php echo $total_data['total']; ?></h2>
</div>

</div>

<h2>Recent Requests</h2>
<br>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Weight</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php

$sql="SELECT * FROM pickup_requests ORDER BY created_at DESC";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

echo "<tr>
<td>".$row['id']."</td>
<td>".$row['name']."</td>
<td>".$row['phone']."</td>
<td>".$row['paper_weight']." kg</td>
<td>".$row['created_at']."</td>
<td>
<a href='delete.php?id=".$row['id']."'>
<button class='delete-btn'>Delete</button>
</a>
</td>
</tr>";

}

?>

</table>

</div>

</body>
</html>