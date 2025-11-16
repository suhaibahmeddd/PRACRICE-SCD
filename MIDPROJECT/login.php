<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: home.php");
        }
        exit;
    } else {
        $error = "❌ Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sports Club Management System</title>
<style>
/* ===== Reset ===== */
*{
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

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

/* ===== Login Box ===== */
.form-container {
  background: #fff;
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

input[type="email"],
input[type="password"] {
  padding: 12px;
  margin-bottom: 18px;
  border: 1.8px solid #ddd;
  border-radius: 6px;
  font-size: 15px;
  transition: all 0.3s ease;
}

input:focus {
  border-color: #00796b;
  outline: none;
}

/* ===== Buttons ===== */
.btn-group {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}

.btn {
  flex: 1;
  padding: 12px;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  border: none;
  font-weight: 600;
  transition: 0.3s;
  text-decoration: none;
  display: inline-block;
}

.btn-primary {
  background: #004d40;
  color: #fff;
}

.btn-primary:hover {
  background: #00796b;
}

.btn-secondary {
  background: #fff;
  border: 2px solid #00796b;
  color: #00796b;
}

.btn-secondary:hover {
  background: #00796b;
  color: #fff;
}

/* ===== Messages ===== */
.error {
  background: #fee;
  color: #c33;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 15px;
  border: 1px solid #fcc;
}

.success {
  background: #eafbea;
  color: #228b22;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 15px;
  border: 1px solid #a3d9a5;
}

/* ===== Responsive ===== */
@media (max-width: 480px) {
  .form-container {
    padding: 35px 20px;
  }
  .btn-group {
    flex-direction: column;
  }
}
</style>
</head>
<body>
<div class="form-container">
    <h2>🏆 Sports Club Login</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if(isset($_SESSION['message'])) { echo "<p class='success'>".$_SESSION['message']."</p>"; unset($_SESSION['message']); } ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <div class="btn-group">
            <input type="submit" value="Login" class="btn btn-primary">
            <a href="signup.php" class="btn btn-secondary">Signup</a>
        </div>
    </form>
</div>
</body>
</html>