<?php
session_start();
include 'db.php';

// Prevent browser from caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "User";

// Fetch Dynamic Stats
$lost_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM lost_items"))['count'];
$found_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM found_items"))['count'];
$my_reports_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT (SELECT COUNT(*) FROM lost_items WHERE user_id=$user_id) + (SELECT COUNT(*) FROM found_items WHERE user_id=$user_id) as total"))['total'];

// Fetch User Matches with images from both lost and found items
$matches_query = "SELECT m.*, 
                  l.image AS lost_image, l.description AS lost_desc, l.location AS lost_location, l.date AS lost_date,
                  f.image AS found_image, f.description AS found_desc, f.location AS found_location, f.date AS found_date
                  FROM item_matches m
                  LEFT JOIN lost_items l ON m.lost_id = l.id
                  LEFT JOIN found_items f ON m.found_id = f.id
                  WHERE l.user_id = $user_id OR f.user_id = $user_id
                  ORDER BY m.created_at DESC";
$matches_result = mysqli_query($conn, $matches_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.3">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body class="report-bg">
    <nav class="navbar">
        <div class="nav-left" style="display:flex; align-items:center; gap:16px;">
            <a href="index.html" class="brand"><img src="assets/images/logo.png" alt="FindIt Logo" style="height:40px; width:auto;" /></a>
            <ul class="nav-links" id="navLinks" style="display:flex; gap:12px; align-items:center; margin:0; padding:0; list-style:none;">
                <li><a href="index.html">Home</a></li>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="search.php?type=lost">Lost</a></li>
                <li><a href="report-lost.php">Report Lost</a></li>
                <li><a href="search.php?type=found">Found</a></li>
                <li><a href="report-found.php">Report Found</a></li>
            </ul>
        </div>
        <div class="nav-right" style="display:flex; align-items:center; gap:12px;">
            <a href="profile.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Add Profile</a>
            <span style="color: #fff; font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <img src="assets/images/5.png" alt="User Avatar" class="nav-avatar" style="width:40px;height:40px;border-radius:50%;object-fit:cover; border:2px solid #fff;" />
            <a href="logout.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Logout</a>
        </div>
    </nav>

    <main class="container mt-4">
        <div class="dashboard-glass-container">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;" class="mb-2">
                <div>
                    <h2 style="color: #002d5a; margin-bottom: 0.25rem;">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h2>
                    <p style="color: #333; font-weight: 500;">Here's a quick overview of our community activity.</p>
                </div>
                <div style="display:flex; gap: 10px;">
                    <a href="report-lost.php" class="btn btn-primary" style="padding: 0.6rem 1.2rem; border-radius: 10px;">+ Report Lost</a>
                    <a href="report-found.php" class="btn btn-secondary" style="padding: 0.6rem 1.2rem; border-radius: 10px;">+ Report Found</a>
                </div>
            </div>

            <!-- Search Bar Section -->
            <form method="GET" action="search.php" style="margin-top: 1.5rem; margin-bottom: 2rem;">
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" name="q" class="form-control" placeholder="Search for keys, phones, bags..." style="background: rgba(255,255,255,0.7); flex: 1; padding: 0.8rem; border-radius: 8px; border: 1px solid #ccc;">
                    <select name="type" class="form-control" style="max-width: 200px; background: rgba(255,255,255,0.7); padding: 0.8rem; border-radius: 8px; border: 1px solid #ccc;">
                        <option value="all">All Status</option>
                        <option value="lost">Lost Only</option>
                        <option value="found">Found Only</option>
                    </select>
                    <button type="submit" class="btn btn-primary" style="padding: 0.8rem 1.5rem; border-radius: 8px;">Search</button>
                </div>
            </form>

            <!-- Stats Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 2rem;">
                <div class="stats-glass-card">
                    <div class="label">Total Lost Items</div>
                    <div class="count"><?php echo $lost_count; ?></div>
                    <p style="color:#555; font-size:0.9rem;">Help others find their belongings</p>
                </div>

                <div class="stats-glass-card">
                    <div class="label">Total Found Items</div>
                    <div class="count"><?php echo $found_count; ?></div>
                    <p style="color:#555; font-size:0.9rem;">Items ready to be recovered</p>
                </div>

                <div class="stats-glass-card">
                    <div class="label">My Activity</div>
                    <div class="count"><?php echo $my_reports_count; ?></div>
                    <p style="color:#555; font-size:0.9rem;">Total reports filed by you</p>
                </div>
            </div>

            <!-- Quick Access Section -->
            <div style="margin-top: 3rem;">
                <h3 style="color: #002d5a; margin-bottom: 1.5rem;">Quick Access</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem;">
                    <a class="quick-action-glass" href="search.php?type=lost">
                        <div class="icon"><img src="assets/images/3.png" alt="lost" style="width:30px;" /></div>
                        <div><strong>Browse Lost Items</strong><br><small style="color:#666">Search for missing things</small></div>
                    </a>
                    <a class="quick-action-glass" href="search.php?type=found">
                        <div class="icon"><img src="assets/images/4.png" alt="found" style="width:30px;" /></div>
                        <div><strong>Browse Found Items</strong><br><small style="color:#666">Check if your item was found</small></div>
                    </a>
                    <a class="quick-action-glass" href="history.php">
                        <div class="icon"><img src="assets/images/5.png" alt="reports" style="width:30px; border-radius:4px;" /></div>
                        <div><strong>My Report History</strong><br><small style="color:#666">Manage your previous posts</small></div>
                    </a>
                </div>
            </div>

            <!-- AI Matches Notifications Section -->
            <div style="margin-top: 3rem;">
                <h3 style="color: #002d5a; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                    <span style="background: linear-gradient(135deg, #0056b3, #00c6ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">AI Smart Match Notifications</span>
                    <span class="pulse-badge">Live Scan</span>
                </h3>
                <?php if (mysqli_num_rows($matches_result) > 0): ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(100%, 1fr)); gap: 1.5rem;">
                        <?php while($match = mysqli_fetch_assoc($matches_result)): ?>
                            <?php 
                                $percent = floatval($match['match_percent']);
                                $color = ($percent >= 85) ? '#28a745' : (($percent >= 75) ? '#007bff' : '#ffc107');
                                $bg_glow = ($percent >= 85) ? 'rgba(40, 167, 69, 0.08)' : 'rgba(0, 123, 255, 0.08)';
                                $lost_img = !empty($match['lost_image']) ? $match['lost_image'] : 'assets/images/no-image.svg';
                                $found_img = !empty($match['found_image']) ? $match['found_image'] : 'assets/images/no-image.svg';
                                // SVG circle dash calculation for percentage ring
                                $circumference = 2 * 3.14159 * 54;
                                $dash_offset = $circumference - ($circumference * $percent / 100);
                            ?>
                            <div class="ai-match-card-v2" style="border-left: 6px solid <?php echo $color; ?>; background: <?php echo $bg_glow; ?>;">
                                <!-- Header Row -->
                                <div class="ai-match-v2-header">
                                    <div class="ai-match-v2-badge" style="background: <?php echo $color; ?>22; color: <?php echo $color; ?>;">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                        <span class="ai-match-status" style="color: <?php echo $color; ?>;"><?php echo htmlspecialchars($match['status']); ?></span>
                                    </div>
                                    <span class="ai-match-score" style="background: <?php echo $color; ?>22; color: <?php echo $color; ?>;"><?php echo number_format($percent, 1); ?>% Probability</span>
                                </div>

                                <!-- Image Comparison Section -->
                                <div class="ai-match-images-row">
                                    <!-- Lost Item -->
                                    <div class="ai-match-item-card lost-side">
                                        <div class="ai-match-item-label"><span class="label-dot lost-dot"></span> Lost Item</div>
                                        <div class="ai-match-img-wrapper">
                                            <img src="<?php echo htmlspecialchars($lost_img); ?>" alt="Lost: <?php echo htmlspecialchars($match['lost_title']); ?>" class="ai-match-img" />
                                        </div>
                                        <div class="ai-match-item-title"><?php echo htmlspecialchars($match['lost_title']); ?></div>
                                        <?php if (!empty($match['lost_location'])): ?>
                                            <div class="ai-match-item-meta">📍 <?php echo htmlspecialchars($match['lost_location']); ?></div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Match Circle -->
                                    <div class="ai-match-circle-container">
                                        <svg class="ai-match-ring" viewBox="0 0 120 120">
                                            <circle cx="60" cy="60" r="54" fill="none" stroke="#e0e0e0" stroke-width="8" />
                                            <circle cx="60" cy="60" r="54" fill="none" stroke="<?php echo $color; ?>" stroke-width="8"
                                                stroke-dasharray="<?php echo $circumference; ?>" 
                                                stroke-dashoffset="<?php echo $dash_offset; ?>"
                                                stroke-linecap="round"
                                                transform="rotate(-90 60 60)" />
                                        </svg>
                                        <div class="ai-match-circle-text">
                                            <span class="ai-match-percent" style="color: <?php echo $color; ?>;"><?php echo number_format($percent, 0); ?>%</span>
                                            <span class="ai-match-label">Match</span>
                                        </div>
                                        <div class="ai-match-connector-line left-line" style="background: <?php echo $color; ?>;"></div>
                                        <div class="ai-match-connector-line right-line" style="background: <?php echo $color; ?>;"></div>
                                    </div>

                                    <!-- Found Item -->
                                    <div class="ai-match-item-card found-side">
                                        <div class="ai-match-item-label"><span class="label-dot found-dot"></span> Found Item</div>
                                        <div class="ai-match-img-wrapper">
                                            <img src="<?php echo htmlspecialchars($found_img); ?>" alt="Found: <?php echo htmlspecialchars($match['found_title']); ?>" class="ai-match-img" />
                                        </div>
                                        <div class="ai-match-item-title"><?php echo htmlspecialchars($match['found_title']); ?></div>
                                        <?php if (!empty($match['found_location'])): ?>
                                            <div class="ai-match-item-meta">📍 <?php echo htmlspecialchars($match['found_location']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Description Text -->
                                <p class="ai-match-text">Our AI found a potential match between <strong>"<?php echo htmlspecialchars($match['lost_title']); ?>"</strong> and <strong>"<?php echo htmlspecialchars($match['found_title']); ?>"</strong>.</p>

                                <!-- Action Button -->
                                <div class="ai-match-v2-actions">
                                    <a href="view-match.php?lost_id=<?php echo $match['lost_id']; ?>&found_id=<?php echo $match['found_id']; ?>" class="btn btn-primary" style="padding: 0.6rem 1.8rem; font-size: 0.95rem; border-radius: 10px; background: <?php echo $color; ?>; border:none;">🔍 Review Match</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="ai-empty-state">
                        <div class="ai-scan-icon">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#999" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
                        </div>
                        <p>Scanning for matches... No AI matches found in our database yet.</p>
                        <small>The system automatically connects lost and found reports using visual and textual analysis.</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer style="background: none; border: none; color: #fff;">
        <p>&copy; 2026 FindIt Lost & Found. All rights reserved.</p>
    </footer>

    <script src="assets/js/script.js?v=2.2"></script>
</body>
</html>