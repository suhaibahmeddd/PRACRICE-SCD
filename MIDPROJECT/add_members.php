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
    $contact = $conn->real_escape_string($_POST['contact']);
    $membership_type = $conn->real_escape_string($_POST['membership_type']);
    $status = $conn->real_escape_string($_POST['status']);

    $sql = "INSERT INTO members (first_name, last_name, email, contact, membership_type, status, join_date) 
            VALUES ('$first_name', '$last_name', '$email', '$contact', '$membership_type', '$status', NOW())";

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
body { 
    font-family: "Poppins", sans-serif; 
    margin: 0; 
    padding: 0; 
    background: url('images/add_members.jpg') no-repeat center center fixed; 
    background-size: cover; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    min-height: 100vh;
}

.container { 
    width: 90%;
    max-width: 600px; 
    background: rgba(255, 255, 255, 0.92); 
    border-radius: 12px; 
    padding: 30px; 
    box-shadow: 0 8px 20px rgba(0,0,0,0.2); 
}

h1 { 
    text-align: center; 
    color: #004d40; 
    margin-bottom: 25px; 
    text-transform: uppercase;
    letter-spacing: 1px;
}

form { 
    display: flex; 
    flex-direction: column; 
    gap: 15px; 
}

input, select { 
    padding: 12px; 
    border: 1px solid #ccc; 
    border-radius: 6px; 
    font-size: 15px; 
}

input:focus, select:focus { 
    border-color: #00796b; 
    outline: none; 
}

button { 
    padding: 12px; 
    background: #004d40; 
    color: #fff; 
    border: none; 
    border-radius: 6px; 
    cursor: pointer; 
    font-weight: 600; 
    transition: background 0.3s;
}

button:hover { 
    background: #00796b; 
}

a.back { 
    text-decoration: none; 
    color: #00796b; 
    font-weight: 500; 
    display: inline-block; 
    margin-top: 15px; 
}

a.back:hover { 
    text-decoration: underline; 
}
</style>
</head>
<body>
<div class="container">
    <h1>➕ Add New Member</h1>
    <form method="POST">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="contact" placeholder="Contact" required>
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