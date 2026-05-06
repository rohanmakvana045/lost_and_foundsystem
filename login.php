<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        echo "<script>alert('All fields are required'); window.history.back();</script>";
        exit();
    }

    $username = mysqli_real_escape_string($conn, $username);
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password'); window.history.back();</script>";
            exit();
        }
    } else {
        echo "<script>alert('Username not found'); window.history.back();</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-split-bg">

    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-left" style="display:flex; align-items:center; gap:16px;">
            <a href="index.html" class="brand"><img src="assets/images/logo.png" alt="FindIt Logo" style="height:40px; width:auto;"/></a>
            <ul class="nav-links" id="navLinks" style="display:flex; gap:12px; align-items:center; margin:0; padding:0; list-style:none;">
                <li><a href="index.html">Home</a></li>
                <li><a href="search.php?type=lost">Lost</a></li>
                <li><a href="report-lost.php">Report Lost</a></li>
                <li><a href="search.php?type=found">Found</a></li>
                <li><a href="report-found.php">Report Found</a></li>
            </ul>
        </div>
        <div class="nav-right" style="display:flex; align-items:center; gap:12px;">
            <a href="admin_login.php" class="btn btn-secondary" style="padding:0.3rem 1rem; border-color: #64748b; color: #64748b;">Admin</a>
            <a href="register.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Register</a>
            <button class="hamburger" id="hamburger">☰</button>
        </div>
    </nav>

    <!-- Split Layout -->
    <div class="auth-split-wrapper">

        <!-- Left: Form -->
        <div class="auth-split-form">
            <div class="auth-form-inner">
                <h2 class="auth-title">Login</h2>

                <form id="loginForm" action="login.php" method="POST">

                    <div class="form-group">
                        <label for="username">User Name</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
                    </div>

                    <div class="form-group" style="position:relative;">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                        <span class="pwd-toggle" onclick="togglePassword('password', this)">👁</span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-1">Login</button>
                </form>

                <div class="text-center mt-2" style="font-size: 0.9rem;">
                    Don't have an account? <a href="register.php">Sign up</a>
                </div>
            </div>
        </div>

        <!-- Right: Image Panel -->
        <div class="auth-split-image">
            <img src="assets/images/1.png?v=2.2" alt="FindIt Visual" class="split-img">
            <div class="split-overlay">
                <div class="split-overlay-card">
                    <h3>Welcome to Our Lost and Found Website!</h3>
                    <p>We're excited to help you find and recover lost items. Easily report lost belongings, search for found items, and connect with others.</p>
                    <p style="margin-top:0.75rem;">Thank you for choosing our service. Need assistance? Feel free to contact us.</p>
                    <p style="margin-top:0.5rem; font-weight:600;">Happy searching and best of luck!</p>
                </div>
            </div>
        </div>

    </div>

    <script src="assets/js/script.js?v=2.2"></script>
    <script>
        function togglePassword(fieldId, icon) {
            const field = document.getElementById(fieldId);
            if (field.type === 'password') {
                field.type = 'text';
                icon.style.opacity = '1';
            } else {
                field.type = 'password';
                icon.style.opacity = '0.5';
            }
        }
    </script>
</body>
</html>
