<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "User";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Found Item - FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="report-bg">
    <nav class="navbar">
        <div class="nav-left" style="display:flex; align-items:center; gap:16px;">
            <a href="index.html" class="brand"><img src="assets/images/logo.png" alt="FindIt Logo" style="height:40px; width:auto;"/></a>
            <ul class="nav-links" id="navLinks" style="display:flex; gap:12px; align-items:center; margin:0; padding:0; list-style:none;">
                <li><a href="index.html">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="search.php?type=lost">Lost</a></li>
                <li><a href="report-lost.php">Report Lost</a></li>
                <li><a href="search.php?type=found">Found</a></li>
                <li><a href="report-found.php" class="active">Report Found</a></li>
            </ul>
        </div>
        <div class="nav-right" style="display:flex; align-items:center; gap:12px;">
            <a href="profile.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Add Profile</a>
            <span style="color: #fff; font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <img src="assets/images/5.png" alt="User Avatar" class="nav-avatar" style="width:40px;height:40px;border-radius:50%;object-fit:cover; border:2px solid #fff;"/>
            <a href="logout.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Logout</a>
        </div>
    </nav>

    <main class="form-container">
        <div class="glass-form-card">
            <h2 class="text-center mb-1">Report Found Item</h2>
            <p class="text-center mb-2" style="color: rgba(255,255,255,0.9); font-weight: 500;">Thank you for helping! Please describe what you found.</p>

            <form id="reportFoundForm" action="process_found.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Item Name</label>
                    <input type="text" id="foundItemName" name="title" class="form-control" placeholder="e.g. Apple AirPods Pro" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="foundItemDesc" name="description" class="form-control" rows="4" placeholder="Provide details. Don't reveal EVERYTHING so the real owner can verify." required></textarea>
                </div>

                <div class="form-group" style="display: flex; gap: 1rem;">
                    <div style="flex: 1;">
                        <label for="location">Location Found</label>
                        <input type="text" id="locationFound" name="location" class="form-control" placeholder="e.g. Cafeteria Table 4" required>
                    </div>
                    <div style="flex: 1;">
                        <label for="date">Date Found</label>
                        <input type="date" id="dateFound" name="date" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="image">Upload Image (Optional)</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*" style="background: rgba(255,255,255,0.7);">
                </div>

                <button type="submit" id="submitBtn" class="btn btn-primary btn-block mt-2" style="border-radius:10px; padding:15px; font-weight:700; font-size:1.1rem;">Submit Report</button>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 FindIt Lost & Found. All rights reserved.</p>
    </footer>

    <script>
        document.getElementById('reportFoundForm').onsubmit = function() {
            var btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.innerText = 'Processing Match... Please wait';
            btn.style.opacity = '0.7';
            btn.style.cursor = 'not-allowed';
        };
    </script>
    <script src="assets/js/script.js?v=2.2"></script>
</body>
</html>
