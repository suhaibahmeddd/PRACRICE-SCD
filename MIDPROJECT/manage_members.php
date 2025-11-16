<?php
session_start();
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all members
$result = $conn->query("SELECT * FROM members");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Members - Admin Dashboard</title>
<style>
/* ===== Global Styles ===== */
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    height: 100vh;
    background: 
        linear-gradient(rgba(0, 77, 64, 0.6), rgba(0, 77, 64, 0.6)),
        url('images/manage_members.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    color: #333;
}

/* ===== Container Card ===== */
.container {
    width: 90%;
    max-width: 1200px;
    margin-top: 50px;
    padding: 25px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    backdrop-filter: blur(3px);
}

/* ===== Heading ===== */
h1 {
    text-align: center;
    color: #004d40;
    margin-bottom: 25px;
    letter-spacing: 1px;
}

/* ===== Add Button ===== */
.add-member {
    display: inline-block;
    margin-bottom: 15px;
    padding: 10px 15px;
    background: #004d40;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 600;
    transition: background 0.3s;
}
.add-member:hover {
    background: #00796b;
}

/* ===== Table Styling ===== */
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
}
table th, table td {
    border: 1px solid #ddd;
    padding: 12px 10px;
    text-align: center;
    font-size: 15px;
}
table th {
    background-color: #00796b;
    color: #fff;
}
table tr:nth-child(even) {
    background-color: #e0f7fa;
}
table tr:hover {
    background-color: #b2dfdb;
}

/* ===== Action Buttons ===== */
.action {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    transition: background 0.3s;
}
.edit {
    background: #0288d1;
}
.edit:hover {
    background: #0277bd;
}
.delete {
    background: #c62828;
}
.delete:hover {
    background: #b71c1c;
}
</style>
</head>
<body>
<div class="container">
    <h1>Manage Members</h1>
    <a href="add_members.php" class="add-member">+ Add New Member</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Membership Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['Member_ID']) ?></td>
                    <td><?= htmlspecialchars($row['First_Name'] . ' ' . $row['Last_Name']) ?></td>
                    <td><?= htmlspecialchars($row['Email']) ?></td>
                    <td><?= htmlspecialchars($row['Contact']) ?></td>
                    <td><?= htmlspecialchars($row['Membership_Type']) ?></td>
                    <td><?= htmlspecialchars($row['Status']) ?></td>
                    <td>
                        <a href="edit_member.php?id=<?= $row['Member_ID'] ?>" class="action edit">Edit</a>
                        <a href="delete_member.php?id=<?= $row['Member_ID'] ?>" class="action delete" onclick="return confirm('Are you sure you want to delete this member?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No members found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>