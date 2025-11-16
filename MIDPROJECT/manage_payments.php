<?php
session_start();
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch payments
$query = "
    SELECT p.payment_id, m.First_Name, m.Last_Name, p.amount, p.payment_date, p.payment_type, p.description
    FROM payments p
    JOIN members m ON p.member_id = m.Member_ID
    ORDER BY p.payment_date DESC
";

$result = $conn->query($query);

// Debug if error
if(!$result){
    die("Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Payments - Admin Dashboard</title>
<style>
body{font-family:"Poppins",sans-serif;margin:0;padding:0;background:#f1f8e9;display:flex;justify-content:center;align-items:flex-start;}
.container{width:95%;max-width:1200px;margin-top:50px;padding:25px;background:#fff;border-radius:15px;box-shadow:0 6px 20px rgba(0,0,0,0.2);}
h1{text-align:center;color:#004d40;margin-bottom:25px;}
table{width:100%;border-collapse:collapse;border-radius:10px;overflow:hidden;}
table th, table td{border:1px solid #ddd;padding:12px 10px;text-align:center;font-size:15px;}
table th{background-color:#00796b;color:#fff;}
table tr:nth-child(even){background-color:#e0f7fa;}
table tr:hover{background-color:#b2dfdb;}
</style>
</head>
<body>
<div class="container">
<h1>Manage Payments</h1>
<table>
    <tr>
        <th>ID</th>
        <th>Member</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Payment Type</th>
        <th>Description</th>
    </tr>

    <?php if($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['payment_id']) ?></td>
            <td><?= htmlspecialchars($row['First_Name'] . " " . $row['Last_Name']) ?></td>
            <td>$<?= number_format($row['amount'], 2) ?></td>
            <td><?= $row['payment_date'] ?></td>
            <td><?= htmlspecialchars($row['payment_type']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="6">No payments found.</td></tr>
    <?php endif; ?>
</table>
</div>
</body>
</html>
