<?php
session_start();
include 'db.php';

// Check if member is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'member') {
    header("Location: login.php");
    exit;
}

// Fetch current user data
$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $conn->query("UPDATE users SET name='$name', email='$email', password='$password' WHERE id='$user_id'");
    $success = "✅ Profile updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Profile - Sports Club</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #f1f8e9;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    border-top: 6px solid #00796b;
}
h1 {
    text-align: center;
    color: #004d40;
    margin-bottom: 25px;
}
form {
    display: flex;
    flex-direction: column;
}
label {
    font-weight: 500;
    margin-bottom: 5px;
    color: #444;
}
input[type="text"],
input[type="email"],
input[type="password"] {
    padding: 12px;
    margin-bottom: 18px;
    border: 1.8px solid #ddd;
    border-radius: 6px;
    font-size: 15px;
    transition: all 0.3s ease;
    width: 100%;
}
input:focus {
    border-color: #00796b;
    outline: none;
}
button {
    padding: 12px;
    background: #004d40;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
}
button:hover {
    background: #00796b;
}
.success {
    background: #eafbea;
    color: #228b22;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    border: 1px solid #a3d9a5;
    text-align: center;
}
.nav {
    text-align: center;
    margin-top: 15px;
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
@media (max-width: 480px) {
    .container {
        padding: 25px 15px;
        margin: 30px auto;
    }
}
</style>
</head>
<body>
<div class="container">
    <h1>⚡ Update Profile</h1>

    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="POST" action="">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" value="<?= htmlspecialchars($user['password']) ?>" required>

        <button type="submit">Update Profile</button>
    </form>

    <div class="nav">
        <a href="home.php">Back to Home</a>
    </div>
</div>
</body>
</html>