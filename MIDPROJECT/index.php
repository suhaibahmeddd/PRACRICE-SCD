<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to Sports Club</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ===== BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
              background: url('images/sports-bg.jpg') center/cover no-repeat;
            height: 100vh;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* ===== HERO SECTION ===== */
        .hero {
            position: relative;
            height: 100vh;
            text-align: center;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(40, 40, 70, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-text {
            position: relative;
            z-index: 2;
            max-width: 700px;
            padding: 20px;
        }

        .hero-text h1 {
            font-size: 2.8rem;
            color: #fff;
            margin-bottom: 15px;
        }

        .hero-text p {
            font-size: 1.2rem;
            color: #ddd;
            margin-bottom: 30px;
        }

        /* ===== BUTTON GROUP ===== */
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            border: 2px solid #fff;
            color: white;
            background: transparent;
        }

        .btn-secondary:hover {
            background: white;
            color: #333;
        }

        /* ===== CONTACT SECTION ===== */
        .contact {
            background: #111;
            text-align: center;
            padding: 20px 0;
            color: #aaa;
        }

        .contact h2 {
            color: #fff;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<!-- HERO SECTION -->
<section class="hero">
    <div class="overlay">
        <div class="hero-text">
            <h1>Welcome to Sports Club</h1>
            <p>Join our community — fitness, teamwork, and sports excellence await!</p>
            <div class="btn-group">
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="signup.php" class="btn btn-secondary">Signup</a>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact">
    <h2>Contact Us</h2>
    <p>Email: info@sportsclub.com | Phone: +92 300 1234567</p>
</section>

</body>
</html>