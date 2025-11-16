<?php
session_start();
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all bookings with member and sport info
$result = $conn->query("
    SELECT b.booking_id, m.First_Name, m.Last_Name, s.sport_name, b.session_date, b.status
    FROM booking b
    JOIN members m ON b.member_id = m.Member_ID
    JOIN sports s ON b.sport_id = s.sport_id
    ORDER BY b.session_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Bookings - Admin Dashboard</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background: linear-gradient(rgba(0,77,64,0.6), rgba(0,77,64,0.6)), url('images/manage_bookings.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    color: #333;
}
.container {
    width: 90%;
    max-width: 1200px;
    margin-top: 50px;
    padding: 25px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}
h1 {
    text-align: center;
    color: #004d40;
    margin-bottom: 25px;
    letter-spacing: 1px;
}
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
.action {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    color: #fff;
    font-weight: 500;
    transition: background 0.3s;
}
.edit { background: #0288d1; }
.edit:hover { background: #0277bd; }
.delete { background: #c62828; }
.delete:hover { background: #b71c1c; }
</style>
</head>
<body>
<div class="container">
    <h1>Manage Bookings</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Member Name</th>
            <th>Sport</th>
            <th>Session Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php if($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['booking_id']) ?></td>
                    <td><?= htmlspecialchars($row['First_Name'] . ' ' . $row['Last_Name']) ?></td>
                    <td><?= htmlspecialchars($row['sport_name']) ?></td>
                    <td><?= htmlspecialchars($row['session_date']) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                    <td>
                        <a href="edit_booking.php?id=<?= $row['booking_id'] ?>" class="action edit">Edit</a>
                        <a href="delete_booking.php?id=<?= $row['booking_id'] ?>" class="action delete" onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No bookings found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>

