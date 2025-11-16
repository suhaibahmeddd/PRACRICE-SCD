<?php
session_start();
if(!isset($_SESSION['email']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Sports Club</title>
<style>
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: #f4f7f6;
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: linear-gradient(135deg, #004d40, #00796b);
    color: white;
    display: flex;
    flex-direction: column;
    padding: 20px 0;
    position: fixed;
    height: 100%;
    box-shadow: 3px 0 10px rgba(0,0,0,0.2);
}
.sidebar h2 {
    text-align: center;
    margin-bottom: 25px;
    letter-spacing: 1px;
}
.sidebar a {
    display: block;
    padding: 12px 25px;
    color: white;
    text-decoration: none;
    transition: background 0.3s;
    font-weight: 500;
}
.sidebar a:hover, .sidebar a.active {
    background: rgba(255, 255, 255, 0.15);
    border-left: 4px solid #fff;
}

/* Main Content */
.main-content {
    flex: 1;
    margin-left: 250px;
    padding: 30px;
}
header {
    background: #fff;
    padding: 15px 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
}
header h1 {
    margin: 0;
    color: #004d40;
    font-size: 24px;
}
iframe {
    width: 100%;
    height: calc(100vh - 100px);
    border: none;
    margin-top: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}
.logout {
    margin-top: auto;
    background: #c62828;
    text-align: center;
    padding: 10px;
    border-radius: 6px;
    margin: 15px;
    text-decoration: none;
    color: #fff;
    font-weight: 600;
}
.logout:hover {
    background: #b71c1c;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>🏆 Admin Panel</h2>
    <a href="admin_dashboard.php" class="active">🏠 Dashboard</a>
    <a href="manage_members.php" target="contentFrame">👥 Manage Members</a>
    <a href="manage_sports.php" target="contentFrame">⚽ Manage Sports</a>
    <a href="manage_bookings.php" target="contentFrame">🗓️ Manage Bookings</a>
    <a href="manage_payments.php" target="contentFrame">💳 Manage Payments</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<div class="main-content">
    <header>
        <h1>Welcome, Admin</h1>
    </header>

    <iframe name="contentFrame" src="manage_members.php"></iframe>
</div>

</body>
</html>
