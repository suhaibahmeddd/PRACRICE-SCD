<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'member') {
    header("Location: login.php");
    exit;
}

// Sample sports list
$sports = [
    ['name' => 'Tennis', 'description' => 'Play singles or doubles on our tennis courts.'],
    ['name' => 'Swimming', 'description' => 'Indoor swimming pool for all levels.'],
    ['name' => 'Football', 'description' => 'Join our football sessions every weekend.'],
    ['name' => 'Basketball', 'description' => 'Indoor basketball court for members.'],
    ['name' => 'Yoga', 'description' => 'Morning and evening yoga sessions.']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Sports - Sports Club</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f1f8e9;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 20px;
}
h1 {
    text-align: center;
    color: #004d40;
    margin-bottom: 30px;
}
.cards {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}
.card {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    width: 220px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}
.card:hover {
    transform: translateY(-5px);
}
.card h2 {
    font-size: 22px;
    color: #00796b;
    margin-bottom: 10px;
}
.card p {
    font-size: 14px;
    color: #555;
}
.nav {
    text-align: center;
    margin-bottom: 30px;
}
.nav a {
    text-decoration: none;
    background: #00796b;
    color: #fff;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 600;
    margin: 0 10px;
    transition: 0.3s;
}
.nav a:hover {
    background: #004d40;
}
</style>
</head>
<body>
<div class="container">
    <h1>🏅 Available Sports</h1>

    <div class="nav">
        <a href="home.php">Back to Home</a>
    </div>

    <div class="cards">
        <?php foreach($sports as $sport): ?>
        <div class="card">
            <h2><?= htmlspecialchars($sport['name']) ?></h2>
            <p><?= htmlspecialchars($sport['description']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>