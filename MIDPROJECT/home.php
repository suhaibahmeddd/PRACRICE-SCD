<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'member') {
    header("Location: login.php");
    exit;
}

$member = $_SESSION;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Member Home - Sports Club</title>
<style>
body { 
    font-family: "Poppins", sans-serif; 
    margin: 0; 
    padding: 0; 
    background: url('images/home.php.jpg') no-repeat center center fixed; 
    background-size: cover; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    min-height: 100vh;
}

.container { 
    width: 90%;
    max-width: 1000px; 
    background: rgba(255, 255, 255, 0.92); 
    border-radius: 12px; 
    padding: 30px; 
    box-shadow: 0 8px 20px rgba(0,0,0,0.2); 
}

h1 { 
    color: #004d40; 
    margin-bottom: 20px; 
    text-align: center; 
    font-size: 28px; 
    letter-spacing: 1px;
}

.nav { 
    display: flex; 
    justify-content: center; 
    gap: 20px; 
    margin-bottom: 30px; 
    flex-wrap: wrap;
}

.nav a { 
    text-decoration: none; 
    background: #00796b; 
    color: #fff; 
    padding: 10px 20px; 
    border-radius: 6px; 
    font-weight: 600; 
    transition: 0.3s; 
}

.nav a:hover { 
    background: #004d40; 
}

.cards { 
    display: flex; 
    justify-content: center; 
    flex-wrap: wrap; 
    gap: 20px; 
    margin-top: 30px; 
}

.card { 
    background: rgba(224, 247, 250, 0.95); 
    border-radius: 10px; 
    padding: 20px; 
    width: 200px; 
    text-align: center; 
    box-shadow: 0 5px 10px rgba(0,0,0,0.1); 
    cursor: pointer; 
    transition: 0.3s; 
}

.card:hover { 
    transform: translateY(-5px); 
    box-shadow: 0 8px 15px rgba(0,0,0,0.15); 
}

.card h2 { 
    font-size: 22px; 
    color: #00796b; 
    margin-bottom: 8px; 
}

.card p { 
    font-size: 15px; 
    color: #333; 
}

.logout { 
    text-align: center; 
    margin-top: 30px; 
}

.logout a { 
    padding: 10px 20px; 
    background: #004d40; 
    color: #fff; 
    text-decoration: none; 
    border-radius: 6px; 
    font-weight: 600;
    transition: 0.3s;
}

.logout a:hover { 
    background: #00796b; 
}
</style>
</head>
<body>
<div class="container">
    <h1>🏅 Welcome, <?= htmlspecialchars($member['name']) ?></h1>
    
    <!-- Navigation Links -->
    <div class="nav">
        <a href="view_sports.php">View Sports</a>
        <a href="contact_admin.php">Contact Admin</a>
        <a href="update_profile.php">Update Profile</a>
    </div>

    <!-- Member Info Cards -->
    <div class="cards">
        <div class="card">
            <h2><?= htmlspecialchars($member['email']) ?></h2>
            <p>Email</p>
        </div>
        <div class="card">
            <h2><?= htmlspecialchars($member['role']) ?></h2>
            <p>Role</p>
        </div>
        <div class="card">
            <h2>Basic</h2>
            <p>Membership</p>
        </div>
        <div class="card">
            <h2>3</h2>
            <p>Upcoming Events</p>
        </div>
        <div class="card">
            <h2>5</h2>
            <p>Available Sports</p>
        </div>

        <!-- Booking Card -->
        <div class="card" onclick="window.location.href='new_bookings.php'">
            <h2>📅</h2>
            <p>Book a Session</p>
        </div>
    </div>

    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</div>
</body>
</html>