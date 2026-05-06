<?php
session_start();
include 'db.php';

// Prevent browser from caching this page — back button won't show page after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch Lost Items reported by this user
$lost_query = "SELECT * FROM lost_items WHERE user_id = $user_id ORDER BY id DESC";
$lost_result = mysqli_query($conn, $lost_query);

// Fetch Found Items reported by this user
$found_query = "SELECT * FROM found_items WHERE user_id = $user_id ORDER BY id DESC";
$found_result = mysqli_query($conn, $found_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reports History - FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .history-section { border-radius: 12px; background: white; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 2rem; }
        .item-row { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #eee; }
        .item-row:last-child { border-bottom: none; }
        .table-header { font-weight: bold; background: #f8f9fa; padding: 10px 15px; border-radius: 8px; margin-bottom: 10px; display: flex; justify-content: space-between; }
    </style>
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
                <li><a href="report-found.php">Report Found</a></li>
            </ul>
        </div>
        <div class="nav-right" style="display:flex; align-items:center; gap:12px;">
            <a href="profile.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Add Profile</a>
            <span style="color: #fff; font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <img src="assets/images/5.png" alt="User Avatar" class="nav-avatar" style="width:40px;height:40px;border-radius:50%;object-fit:cover; border:2px solid #fff;"/>
            <a href="logout.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Logout</a>
        </div>
    </nav>

    <main class="container mt-4">
        <div class="dashboard-glass-container">
            <div class="mb-2">
                <h2 style="color: #002d5a;">My Reports History</h2>
                <p style="color: #333; font-weight: 500;">View and manage all items you have reported as lost or found.</p>
            </div>

        <!-- Lost Items History -->
        <div class="history-section">
            <h3>Lost Items Reported</h3>
            <div class="table-header mt-1">
                <span>Item Name & Location</span>
                <span>Date Reported</span>
            </div>
            <?php if (mysqli_num_rows($lost_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($lost_result)): ?>
                    <div class="item-row">
                        <div>
                            <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                            <small style="color:#000; font-weight: 700;"><?php echo htmlspecialchars($row['location']); ?></small>
                        </div>
                        <div>
                            <span class="badge lost" style="background:#f8d7da; color:#721c24; padding: 4px 10px; border-radius: 4px; font-weight: 700;"><?php echo $row['date']; ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="padding: 20px; color: #1a1a1a; font-weight:700; text-align: center;">No items reported yet.</p>
            <?php endif; ?>
        </div>

        <!-- Found Items History -->
        <div class="history-section">
            <h3>Found Items Reported</h3>
            <div class="table-header mt-1">
                <span>Item Name & Location</span>
                <span>Date Reported</span>
            </div>
            <?php if (mysqli_num_rows($found_result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($found_result)): ?>
                    <div class="item-row">
                        <div>
                            <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                            <small style="color:#000; font-weight: 700;"><?php echo htmlspecialchars($row['location']); ?></small>
                        </div>
                        <div>
                            <span class="badge found" style="background:#d4edda; color:#155724; padding: 4px 10px; border-radius: 4px; font-weight: 700;"><?php echo $row['date']; ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="padding: 20px; color: #000; font-weight: 700; text-align: center;">No found items reported yet.</p>
            <?php endif; ?>
        </div>
        
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </main>

    <footer style="margin-top: 4rem;">
        <p>&copy; 2026 FindIt Lost & Found. All rights reserved.</p>
    </footer>
    <script src="assets/js/script.js?v=2.2"></script>
</body>
</html>
