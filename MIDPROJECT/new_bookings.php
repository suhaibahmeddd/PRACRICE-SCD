<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'member') {
    header("Location: login.php");
    exit;
}

// Logged-in member ID
$member_id = $_SESSION['user_id'] ?? null;
if (!$member_id) {
    die("User ID not found in session.");
}

// Handle booking submission
$message = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sport_id = $_POST['sport_id'] ?? '';
    $session_date = $_POST['session_date'] ?? '';

    if ($sport_id && $session_date) {
        $sport_check = $conn->query("SELECT sport_id FROM sports WHERE sport_id='$sport_id'");
        if ($sport_check && $sport_check->num_rows > 0) {
            $insert = $conn->query("INSERT INTO booking (member_id, sport_id, session_date, status) 
                                    VALUES ('$member_id', '$sport_id', '$session_date', 'Confirmed')");
            if ($insert) {
                $message = "✅ Booking successful!";
            } else {
                $error = "❌ Failed to save booking: " . $conn->error;
            }
        } else {
            $error = "❌ Invalid sport selected.";
        }
    } else {
        $error = "❌ Please select a sport and a session date.";
    }
}

// Fetch all sports as numeric array
$sports_result = $conn->query("SELECT sport_id, sport_name, fee FROM sports");
$sports = $sports_result ? $sports_result->fetch_all(MYSQLI_NUM) : [];

// Fetch all bookings as numeric array
$booking_result = $conn->query("
    SELECT b.booking_id, s.sport_name, b.session_date, b.status
    FROM booking b
    JOIN sports s ON b.sport_id = s.sport_id
    WHERE b.member_id = '$member_id'
    ORDER BY b.session_date DESC
");
$bookings = $booking_result ? $booking_result->fetch_all(MYSQLI_NUM) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book a Session - Sports Club</title>
<style>
body{margin:0;padding:0;font-family:Poppins,sans-serif;background:linear-gradient(135deg,#e0f7fa,#f1f8e9);min-height:100vh;display:flex;justify-content:center;align-items:flex-start;padding-top:50px;}
.container{width:100%;max-width:900px;background:#fff;padding:30px 25px;border-radius:12px;box-shadow:0 8px 25px rgba(0,0,0,0.1);}
h2{text-align:center;margin-bottom:25px;color:#004d40;font-size:26px;letter-spacing:1px;}
form{display:flex;flex-direction:column;gap:15px;margin-bottom:30px;}
input[type="date"],select{padding:12px;border:1.8px solid #ddd;border-radius:6px;font-size:15px;transition:all 0.3s ease;}
button{padding:12px;background:#004d40;color:#fff;border:none;border-radius:6px;font-size:16px;font-weight:600;cursor:pointer;transition:0.3s;}
button:hover{background:#00796b;}
table{width:100%;border-collapse:collapse;margin-top:20px;}
th,td{padding:12px 15px;border:1px solid #ddd;text-align:center;}
th{background:#00796b;color:#fff;font-weight:600;}
tr:nth-child(even){background:#f1f8e9;}
.success{background:#eafbea;color:#228b22;padding:10px;border-radius:6px;margin-bottom:15px;border:1px solid #a3d9a5;}
.error{background:#fee;color:#c33;padding:10px;border-radius:6px;margin-bottom:15px;border:1px solid #fcc;}
</style>
</head>
<body>
<div class="container">
    <h2>🏅 Book a Sports Session</h2>

    <?php if($message) echo "<p class='success'>$message</p>"; ?>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <select name="sport_id" required>
            <option value="" disabled selected>Select Sport</option>
            <?php
            for ($i=0; $i < count($sports); $i++) {
                echo '<option value="'.$sports[$i][0].'">'.$sports[$i][1].' (Fee: $'.number_format($sports[$i][2],2).')</option>';
            }
            if (count($sports) === 0) {
                echo '<option disabled>No sports available</option>';
            }
            ?>
        </select>

        <input type="date" name="session_date" required>
        <button type="submit">Book Now</button>
    </form>

    <h2>📋 Your Bookings</h2>
    <?php if (count($bookings) > 0): ?>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>Sport</th>
                <th>Session Date</th>
                <th>Status</th>
            </tr>
            <?php
            for ($i=0; $i < count($bookings); $i++) {
                echo '<tr>';
                echo '<td>'.$bookings[$i][0].'</td>';
                echo '<td>'.$bookings[$i][1].'</td>';
                echo '<td>'.$bookings[$i][2].'</td>';
                echo '<td>'.$bookings[$i][3].'</td>';
                echo '</tr>';
            }
            ?>
        </table>
    <?php else: ?>
        <p>You have no bookings yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
