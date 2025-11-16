<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);
    $confirm_password = $conn->real_escape_string($_POST['confirm_password']);
    $role = $conn->real_escape_string($_POST['role']);

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!');</script>";
    } else {
        $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Signup successful! You can now log in.'); window.location='login.php';</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup - Sports Club Management System</title>
<style>
/* ===== Reset ===== */
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}*

/* ===== Body ===== */
body {
  background: 
    linear-gradient(rgba(0, 77, 64, 0.6), rgba(0, 77, 64, 0.6)), 
    url('images/bg-login.jpg') no-repeat center center fixed;
  background-size: cover;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* ===== Signup Box ===== */
.form-container {
  background: rgba(255, 255, 255, 0.9);
  padding: 50px 40px;
  border-radius: 12px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  width: 100%;
  max-width: 400px;
  border-top: 6px solid #00796b;
  text-align: center;
}

h2 {
  font-size: 26px;
  color: #004d40;
  margin-bottom: 25px;
  letter-spacing: 1px;
}

/* ===== Form ===== */
form {
  display: flex;
  flex-direction: column;
  align-items: stretch;
}

input[type="text"],
input[type="email"],
input[type="password"],
select {
  padding: 12px;
  margin-bottom: 18px;
  border: 1.8px solid #ddd;
  border-radius: 6px;
  font-size: 15px;
  transition: all 0.3s ease;
}

input:focus,
select:focus {
  border-color: #00796b;
  outline: none;
}

/* ===== Buttons ===== */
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

/* ===== Link ===== */
p {
  margin-top: 15px;
  color: #444;
  font-size: 14px;
}

a {
  color: #00796b;
  text-decoration: none;
  font-weight: 500;
}

a:hover {
  text-decoration: underline;
}

/* ===== Responsive ===== */
@media (max-width: 480px) {
  .form-container {
    padding: 35px 20px;
  }
}
</style>
<script>
// Frontend password match validation
function validateForm() {
  let pass = document.getElementById('password').value;
  let confirm = document.getElementById('confirm_password').value;
  if (pass !== confirm) {
    alert('Passwords do not match!');
    return false;
  }
  return true;
}
</script>
</head>
<body>
<div class="form-container">
    <h2>🏆 Sports Club Signup</h2>
    <form method="POST" action="" onsubmit="return validateForm()">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" id="password" name="password" placeholder="Enter Password" required>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
        
        <!-- Role Dropdown -->
        <select name="role" required>
            <option value="" disabled selected>Select Role</option>
            <option value="member">Member</option>
        </select>
        
        <button type="submit">Sign Up</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>