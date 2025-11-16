<?php
session_start();
include 'db.php';

// Admin check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $membership_type = $conn->real_escape_string($_POST['membership_type']);
    $status = $conn->real_escape_string($_POST['status']);

    $sql = "INSERT INTO members (first_name, last_name, email, phone, membership_type, status, join_date) 
            VALUES ('$first_name', '$last_name', '$email', '$phone', '$membership_type', '$status', NOW())";

    if ($conn->query($sql)) {
        echo "<script>alert('Member added successfully!'); window.location='manage_members.php';</script>";
    } else {
        echo "<script>alert('Error: ".$conn->error."');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Member - Admin</title>
<style>
body { font-family:"Poppins",sans-serif; background:#f1f8e9; margin:0; padding:0; }
.container { max-width:600px; margin:50px auto; padding:20px; background:#fff; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
h1 { text-align:center; color:#004d40; margin-bottom:20px;}
form { display:flex; flex-direction:column; gap:15px;}
input, select { padding:12px; border:1px solid #ddd; border-radius:6px; font-size:15px;}
input:focus, select:focus { border-color:#00796b; outline:none;}
button { padding:12px; background:#004d40; color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:600;}
button:hover { background:#00796b; }
a.back { text-decoration:none; color:#00796b; font-weight:500; margin-top:10px; display:inline-block;}
a.back:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
    <h1>➕ Add New Member</h1>
    <form method="POST">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <select name="membership_type" required>
            <option value="" disabled selected>Select Membership Type</option>
            <option value="Basic">Basic</option>
            <option value="Premium">Premium</option>
        </select>
        <select name="status" required>
            <option value="" disabled selected>Select Status</option>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
        <button type="submit">Add Member</button>
    </form>
    <a href="manage_members.php" class="back">← Back to Manage Members</a>
</div>
</body>
</html>