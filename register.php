<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name            = trim($_POST['name']);
    $user_type       = trim($_POST['user_type']);
    $gender          = trim($_POST['gender']);
    $register_number = trim($_POST['register_number']);
    $faculty         = trim($_POST['faculty']);
    $phone           = trim($_POST['phone']);
    $username        = trim($_POST['username']);
    $password        = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($name) || empty($user_type) || empty($gender) || empty($register_number) || empty($faculty) || empty($phone) || empty($username) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('All fields are required'); window.history.back();</script>";
        exit();
    }

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match'); window.history.back();</script>";
        exit();
    }

    $name            = mysqli_real_escape_string($conn, $name);
    $user_type       = mysqli_real_escape_string($conn, $user_type);
    $gender          = mysqli_real_escape_string($conn, $gender);
    $register_number = mysqli_real_escape_string($conn, $register_number);
    $faculty         = mysqli_real_escape_string($conn, $faculty);
    $phone           = mysqli_real_escape_string($conn, $phone);
    $username        = mysqli_real_escape_string($conn, $username);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check duplicate username or register number
    $check_username = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
    $check_reg = mysqli_query($conn, "SELECT id FROM users WHERE register_number = '$register_number'");

    if (mysqli_num_rows($check_username) > 0) {
        echo "<script>alert('Username already exists. Please choose a different username.'); window.history.back();</script>";
        exit();
    }
    
    if (mysqli_num_rows($check_reg) > 0) {
        echo "<script>alert('Register Number already exists. This number is already registered.'); window.history.back();</script>";
        exit();
    }
        $sql = "INSERT INTO users (name, user_type, gender, register_number, faculty, phone, username, password) 
                VALUES ('$name', '$user_type', '$gender', '$register_number', '$faculty', '$phone', '$username', '$hashed_password')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FindIt</title>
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
            <a href="login.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Login</a>
        </div>
    </nav>

    <!-- Split Layout -->
    <div class="auth-split-wrapper">

        <!-- Left: Form -->
        <div class="auth-split-form">
            <div class="auth-form-inner">
                <h2 class="auth-title">Register</h2>

                <form id="registerForm" action="register.php" method="POST">

                    <div class="form-group">
                        <label for="fullname">Name</label>
                        <input type="text" id="fullname" name="name" class="form-control" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="user_type">User Type</label>
                        <select id="user_type" name="user_type" class="form-control" required>
                            <option value="student">Student</option>
                            <option value="faculty">Faculty</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" class="form-control" required>
                            <option value="other">other</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="register_number">Register Number</label>
                        <input type="text" id="register_number" name="register_number" class="form-control" placeholder="e.g. 22CS001" required>
                    </div>

                    <div class="form-group">
                        <label for="faculty">Department / Faculty</label>
                        <select id="faculty" name="faculty" class="form-control" required>
                            <option value="">Select Department</option>
                            <option value="Engineering">Engineering</option>
                            <option value="Science">Science</option>
                            <option value="Arts">Arts</option>
                            <option value="Commerce">Commerce</option>
                            <option value="Management">Management</option>
                            <option value="Law">Law</option>
                            <option value="Medicine">Medicine</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" class="form-control" placeholder="e.g. 9876543210" required>
                    </div>

                    <div class="form-group">
                        <label for="username">User Name</label>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Choose a username" required>
                    </div>

                    <div class="form-group" style="position:relative;">
                        <label for="reg-password">Password</label>
                        <input type="password" id="reg-password" name="password" class="form-control" placeholder="Create a strong password" required>
                        <span class="pwd-toggle" onclick="togglePassword('reg-password', this)">👁</span>
                    </div>

                    <div class="form-group" style="position:relative;">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" id="confirm-password" name="confirm_password" class="form-control" placeholder="Re-enter your password" required>
                        <span class="pwd-toggle" onclick="togglePassword('confirm-password', this)">👁</span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-1">Submit</button>
                </form>

                <div class="text-center mt-2" style="font-size: 0.9rem;">
                    Already have an account? <a href="login.php">Sign in</a>
                </div>
            </div>
        </div>

        <!-- Right: Image Panel -->
        <div class="auth-split-image">
            <img src="assets/images/1.png?v=2.2" alt="FindIt Visual" class="split-img">
            <div class="split-overlay">
                <div class="split-overlay-card">
                    <h3>Welcome to Our Lost and Found Website!</h3>
                    <p>We're excited to help you find and recover lost items. Easily report lost belongings, search for found items, and connect with others. Our user-friendly platform aims to reunite you with your lost possessions quickly and efficiently.</p>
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
