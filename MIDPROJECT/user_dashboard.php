<?php
session_start();
if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit;
}

include "db.php";

// Fetch logged-in member details
$email = $_SESSION['user_email'];
$res = $conn->query("SELECT * FROM members WHERE Email='$email'");
if($res->num_rows > 0){
    $member = $res->fetch_assoc();
} else {
    die("❌ Member not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard - Sports Club</title>
<style>
body{ font-family:'Segoe UI', sans-serif; background:linear-gradient(135deg,#667eea,#764ba2); margin:0; padding:20px;}
.container{ max-width:800px; margin:auto; background:white; padding:30px; border-radius:12px; box-shadow:0 15px 35px rgba(0,0,0,0.1);}
h2{text-align:center;color:#333;margin-bottom:25px;}
table{ width:100%; border-collapse:collapse; margin-top:20px;}
th, td{ padding:12px; border-bottom:1px solid #ddd; text-align:left;}
th{ background:#f8f9fa;}
tr:hover{ background:#f1f1f1;}
.logout-btn{ display:inline-block; padding:10px 20px; background:#dc3545; color:white; text-decoration:none; border-radius:6px; margin-bottom:20px;}
.logout-btn:hover{ background:#c82333;}
</style>
</head>
<body>

<div class="container">
<h2>👋 Welcome, <?= $member['First_Name'] ?>!</h2>

<a href="logout.php" class="logout-btn">🚪 Logout</a>

<table>
<tr><th>Field</th><th>Value</th></tr>
<tr><td>Member ID</td><td><?= $member['Member_ID'] ?></td></tr>
<tr><td>Name</td><td><?= $member['First_Name'] . ' ' . $member['Last_Name'] ?></td></tr>
<tr><td>Gender</td><td><?= $member['Gender'] ?></td></tr>
<tr><td>Date of Birth</td><td><?= $member['DOB'] ?></td></tr>
<tr><td>Email</td><td><?= $member['Email'] ?></td></tr>
<tr><td>Contact</td><td><?= $member['Contact'] ?></td></tr>
<tr><td>Address</td><td><?= $member['Address'] ?></td></tr>
<tr><td>Join Date</td><td><?= $member['Join_Date'] ?></td></tr>
<tr><td>Membership Type</td><td><?= $member['Membership_Type'] ?></td></tr>
<tr><td>Membership Fee</td><td>$<?= $member['Fee'] ?></td></tr>
<tr><td>Status</td><td><?= $member['Status'] ?></td></tr>
</table>

</div>
</body>
</html>
