<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'member') {
    header("Location: login.php");
    exit;
}

// Fetch available sports
$sportsResult = $conn->query("SELECT * FROM sports");

if (!$sportsResult) {
    die("Error fetching sports: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Sports Session</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f1f8e9;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.form-container {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 400px;
    text-align: center;
}
input, select {
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    border-radius: 6px;
    border: 1px solid #ddd;
}
button {
    padding: 12px;
    width: 100%;
    background: #004d40;
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #00796b;
}
</style>
</head>
<body>
<div class="form-container">
<h2>Book a Sports Session</h2>

<form action="new_bookings.php" method="POST">
    <label for="sport">Select Sport</label>
    <select name="sport_id" required>
        <option value="" disabled selected>Select Sport</option>
        <?php while($sport = $sportsResult->fetch_assoc()): ?>
            <option value="<?= $sport['sport_id'] ?>">
                <?= htmlspecialchars($sport['sport_name']) ?> (Fee: $<?= $sport['fee'] ?>)
            </option>
        <?php endwhile; ?>
    </select>

    <label for="session_date">Session Date</label>
    <input type="date" name="session_date" required>

    <button type="submit">Book Session</button>
</form>
</div>
</body>
</html>
