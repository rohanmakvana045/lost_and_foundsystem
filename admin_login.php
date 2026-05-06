<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

// Ensure admin tables exist
$createAdminUsers = "CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
mysqli_query($conn, $createAdminUsers);

$createAdminLogs = "CREATE TABLE IF NOT EXISTS admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
mysqli_query($conn, $createAdminLogs);

$createReportActions = "CREATE TABLE IF NOT EXISTS report_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    report_type ENUM('user','lost','found','match') NOT NULL,
    report_id INT NOT NULL,
    action ENUM('approve','delete','reject') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
mysqli_query($conn, $createReportActions);

// Ensure default admin exists (username: admin, password: admin123)
$defaultAdminUser = 'admin';
$defaultAdminPass = password_hash('admin123', PASSWORD_DEFAULT);
$checkAdmin = mysqli_query($conn, "SELECT * FROM admin_users WHERE username='$defaultAdminUser'");
if ($checkAdmin && mysqli_num_rows($checkAdmin) == 0) {
    mysqli_query($conn, "INSERT INTO admin_users (username, password_hash) VALUES ('$defaultAdminUser', '$defaultAdminPass')");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username && $password) {
        $usernameEsc = mysqli_real_escape_string($conn, $username);
        $sql = "SELECT * FROM admin_users WHERE username='$usernameEsc' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        
        // Debug: check if query succeeded and rows found
        if (!$result) {
            $error = mysqli_error($conn);
            echo "<script>alert('Database error: $error'); window.history.back();</script>";
            exit();
        }
        if (mysqli_num_rows($result) === 0) {
            echo "<script>alert('Username not found or incorrect'); window.history.back();</script>";
            exit();
        }
        $admin = mysqli_fetch_assoc($result);
        if (!password_verify($password, $admin['password_hash'])) {
            echo "<script>alert('Invalid password'); window.history.back();</script>";
            exit();
        }
        // Successful login actions continue below

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        // Log successful login
        mysqli_query($conn, "INSERT INTO admin_logs (admin_id, action, details) VALUES (" . $admin['id'] . ", 'login', 'Successful login')");
        // Regenerate session ID to prevent fixation attacks
        session_regenerate_id(true);
        header('Location: admin_dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">
</head>
<body class="auth-split-bg">
    <div class="auth-split-wrapper">
        <div class="auth-split-form">
            <h2 class="auth-title">Admin Login</h2>
            <form method="POST" action="admin_login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                <div class="form-group" style="position:relative;">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    <span class="pwd-toggle" onclick="togglePassword('password', this)">👁</span>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
        <div class="auth-split-image">
            <img src="assets/images/1.png?v=2.2" alt="Admin Panel" class="split-img">
        </div>
    </div>
    <script src="assets/js/script.js?v=2.2"></script>
    <script>
        function togglePassword(fieldId, icon) {
            const field = document.getElementById(fieldId);
            if (field.type === 'password') { field.type = 'text'; icon.style.opacity = '1'; }
            else { field.type = 'password'; icon.style.opacity = '0.5'; }
        }
    </script>
</body>
</html>
