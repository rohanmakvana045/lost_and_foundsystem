<?php
session_start();
include 'db.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch current user data
$sql = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $user_type = mysqli_real_escape_string($conn, trim($_POST['user_type']));
    $gender = mysqli_real_escape_string($conn, trim($_POST['gender']));
    $faculty = mysqli_real_escape_string($conn, trim($_POST['faculty']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));

    $update = "UPDATE users SET name='$name', user_type='$user_type', gender='$gender', faculty='$faculty', phone='$phone' WHERE id=$user_id";
    if (mysqli_query($conn, $update)) {
        $_SESSION['user_name'] = $name;
        echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating profile'); window.history.back();</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .profile-container {
            max-width: 600px;
            margin: 2rem auto;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .profile-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-blue);
        }

        .profile-info h2 {
            margin-bottom: 0.25rem;
        }

        .profile-info p {
            color: var(--text-light);
            font-size: 0.95rem;
        }

        .profile-badge {
            display: inline-block;
            background: var(--light-blue);
            color: var(--primary-blue);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 4px;
        }
    </style>
</head>

<body class="report-bg">
    <nav class="navbar">
        <div class="nav-left" style="display:flex; align-items:center; gap:16px;">
            <a href="index.html" class="brand"><img src="assets/images/logo.png" alt="FindIt Logo"
                    style="height:40px; width:auto;" /></a>
            <ul class="nav-links" id="navLinks"
                style="display:flex; gap:12px; align-items:center; margin:0; padding:0; list-style:none;">
                <li><a href="index.html">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="search.php?type=lost">Lost</a></li>
                <li><a href="report-lost.php">Report Lost</a></li>
                <li><a href="search.php?type=found">Found</a></li>
                <li><a href="report-found.php">Report Found</a></li>
            </ul>
        </div>
        <div class="nav-right" style="display:flex; align-items:center; gap:12px;">
            <a href="profile.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Add Profile</a>
            <span style="color: #fff; font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <img src="assets/images/5.png" alt="User Avatar" class="nav-avatar"
                style="width:40px;height:40px;border-radius:50%;object-fit:cover; border:2px solid #fff;" />
            <a href="logout.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Logout</a>
        </div>
    </nav>

    <main class="container mt-4">
        <div class="glass-form-card" style="max-width: 800px; margin-top: 2rem;">
            <div class="profile-header">
                <img src="assets/images/5.png" alt="Profile" class="profile-avatar" style="border-color: #fff;">
                <div class="profile-info">
                    <h2 style="color: #002d5a; font-weight: 900; text-shadow: none;">
                        <?php echo htmlspecialchars($user['name']); ?>
                    </h2>
                    <p style="color: #1a1a1a; font-weight: 700;">@<?php echo htmlspecialchars($user['username']); ?></p>
                    <span class="profile-badge"
                        style="background: var(--primary-blue); color: #fff; border: none; padding: 6px 15px;"><?php echo ucfirst(htmlspecialchars($user['user_type'])); ?>
                        • <?php echo htmlspecialchars($user['faculty']); ?></span>
                </div>
            </div>

            <div
                style="background: rgba(255,255,255,0.25); padding: 2rem; border-radius: 15px; border: 1px solid rgba(255,255,255,0.3);">
                <h3 style="margin-bottom: 1.5rem; color: #002d5a;">Edit Profile Details</h3>
                <form action="profile.php" method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label style="color: #000; font-weight: 700;">Full Name</label>
                            <input type="text" name="name" class="form-control"
                                value="<?php echo htmlspecialchars($user['name']); ?>" required
                                style="background: rgba(255,255,255,0.4); color: #000; border-color: rgba(0,0,0,0.1);">
                        </div>
                        <div class="form-group">
                            <label style="color: #000; font-weight: 700;">User Type</label>
                            <select name="user_type" class="form-control"
                                style="background: rgba(255,255,255,0.4); color: #000; border-color: rgba(0,0,0,0.1);">
                                <option value="student" <?php echo ($user['user_type'] == 'student') ? 'selected' : ''; ?>>
                                    Student</option>
                                <option value="faculty" <?php echo ($user['user_type'] == 'faculty') ? 'selected' : ''; ?>>
                                    Faculty</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label style="color: #000; font-weight: 700;">Gender</label>
                            <select name="gender" class="form-control"
                                style="background: rgba(255,255,255,0.4); color: #000; border-color: rgba(0,0,0,0.1);">
                                <option value="male" <?php echo ($user['gender'] == 'male') ? 'selected' : ''; ?>>Male
                                </option>
                                <option value="female" <?php echo ($user['gender'] == 'female') ? 'selected' : ''; ?>>
                                    Female
                                </option>
                                <option value="other" <?php echo ($user['gender'] == 'other') ? 'selected' : ''; ?>>Other
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label style="color: #000; font-weight: 700;">Department / Faculty</label>
                            <select name="faculty" class="form-control"
                                style="background: rgba(255,255,255,0.4); color: #000; border-color: rgba(0,0,0,0.1);">
                                <option value="Engineering" <?php echo ($user['faculty'] == 'Engineering') ? 'selected' : ''; ?>>Engineering</option>
                                <option value="Science" <?php echo ($user['faculty'] == 'Science') ? 'selected' : ''; ?>>
                                    Science</option>
                                <option value="Arts" <?php echo ($user['faculty'] == 'Arts') ? 'selected' : ''; ?>>Arts
                                </option>
                                <option value="Commerce" <?php echo ($user['faculty'] == 'Commerce') ? 'selected' : ''; ?>>
                                    Commerce</option>
                                <option value="Management" <?php echo ($user['faculty'] == 'Management') ? 'selected' : ''; ?>>Management</option>
                                <option value="Law" <?php echo ($user['faculty'] == 'Law') ? 'selected' : ''; ?>>Law
                                </option>
                                <option value="Medicine" <?php echo ($user['faculty'] == 'Medicine') ? 'selected' : ''; ?>>
                                    Medicine</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="color: #000; font-weight: 700;">Phone Number</label>
                        <input type="tel" name="phone" class="form-control"
                            value="<?php echo htmlspecialchars($user['phone']); ?>" required
                            style="background: rgba(255,255,255,0.4); color: #000; border-color: rgba(0,0,0,0.1);">
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-1"
                        style="border-radius: 10px; padding: 12px; font-weight: 700;">Update Profile</button>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 FindIt Lost & Found. All rights reserved.</p>
    </footer>

    <script src="assets/js/script.js?v=2.2"></script>
</body>

</html>