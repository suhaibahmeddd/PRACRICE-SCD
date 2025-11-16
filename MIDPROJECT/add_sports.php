<?php
session_start();
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$message = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sport_name = trim($_POST['sport_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $fee = trim($_POST['fee'] ?? '0');

    if ($sport_name !== '') {
        // ✅ Correct column names according to your table structure
        $stmt = $conn->prepare("INSERT INTO sports (Sport_Name, Description, Fee) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $sport_name, $description, $fee);

        if ($stmt->execute()) {
            $message = "✅ Sport added successfully!";
        } else {
            $error = "❌ Failed to add sport: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "❌ Sport name cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Sport</title>
<style>
body {
    font-family: Poppins, sans-serif;
    background: #f1f8e9;
    padding: 20px;
}
.container {
    max-width: 500px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #004d40;
    margin-bottom: 20px;
}
input, textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ddd;
}
button {
    width: 100%;
    padding: 12px;
    background: #004d40;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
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
}
.error {
    background: #fee;
    color: #c33;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    border: 1px solid #fcc;
}
</style>
</head>
<body>
<div class="container">
<h2>➕ Add New Sport</h2>

<?php if($message) echo "<p class='success'>$message</p>"; ?>
<?php if($error) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="sport_name" placeholder="Sport Name" required>
    <textarea name="description" placeholder="Description (optional)"></textarea>
    <input type="number" step="0.01" name="fee" placeholder="Fee ($)" required>
    <button type="submit">Add Sport</button>
</form>

<a href="manage_sports.php" style="display:block;text-align:center;margin-top:15px;color:#004d40;">← Back to Manage Sports</a>
</div>
</body>
</html>
