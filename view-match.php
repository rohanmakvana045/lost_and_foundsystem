<?php
session_start();
include 'db.php';

// Prevent browser from caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "User";

// Get match ID or lost_id/found_id
$match_id = isset($_GET['match_id']) ? (int)$_GET['match_id'] : 0;
$lost_id = isset($_GET['lost_id']) ? (int)$_GET['lost_id'] : 0;
$found_id = isset($_GET['found_id']) ? (int)$_GET['found_id'] : 0;

// Fetch match data
if ($match_id > 0) {
    $match_sql = "SELECT * FROM item_matches WHERE id = $match_id";
} elseif ($lost_id > 0 && $found_id > 0) {
    $match_sql = "SELECT * FROM item_matches WHERE lost_id = $lost_id AND found_id = $found_id LIMIT 1";
} else {
    echo "<script>alert('Invalid Match Request'); window.location.href='dashboard.php';</script>";
    exit();
}

$match_result = mysqli_query($conn, $match_sql);
$match = mysqli_fetch_assoc($match_result);

if (!$match) {
    echo "<script>alert('Match not found'); window.location.href='dashboard.php';</script>";
    exit();
}

// Fetch Lost Item with reporter info
$lost_sql = "SELECT l.*, u.name as reporter_name, u.phone as reporter_phone, u.faculty as reporter_faculty, u.register_number as reporter_reg
             FROM lost_items l 
             LEFT JOIN users u ON l.user_id = u.id 
             WHERE l.id = {$match['lost_id']}";
$lost_item = mysqli_fetch_assoc(mysqli_query($conn, $lost_sql));

// Fetch Found Item with reporter info
$found_sql = "SELECT f.*, u.name as reporter_name, u.phone as reporter_phone, u.faculty as reporter_faculty, u.register_number as reporter_reg
              FROM found_items f 
              LEFT JOIN users u ON f.user_id = u.id 
              WHERE f.id = {$match['found_id']}";
$found_item = mysqli_fetch_assoc(mysqli_query($conn, $found_sql));

if (!$lost_item || !$found_item) {
    echo "<script>alert('One of the matched items was not found'); window.location.href='dashboard.php';</script>";
    exit();
}

$percent = floatval($match['match_percent']);
$color = ($percent >= 85) ? '#28a745' : (($percent >= 75) ? '#007bff' : '#ffc107');
$status_text = htmlspecialchars($match['status']);
$circumference = 2 * 3.14159 * 54;
$dash_offset = $circumference - ($circumference * $percent / 100);

$lost_img = !empty($lost_item['image']) ? $lost_item['image'] : 'assets/images/no-image.svg';
$found_img = !empty($found_item['image']) ? $found_item['image'] : 'assets/images/no-image.svg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Match Details - FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.3">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* ===== Match Detail Page Styles ===== */
        .match-detail-hero {
            text-align: center;
            padding: 2rem 1rem 1rem;
        }
        .match-detail-hero h1 {
            font-size: 1.8rem;
            color: #002d5a;
            margin-bottom: 0.5rem;
        }
        .match-detail-hero .match-subtitle {
            color: #666;
            font-size: 1rem;
        }

        /* Status Banner */
        .match-status-banner {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            padding: 1rem 2rem;
            border-radius: 16px;
            margin: 1rem auto 2rem;
            max-width: 500px;
        }
        .match-status-banner .status-label {
            font-weight: 900;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .match-status-banner .status-prob {
            font-weight: 700;
            font-size: 0.95rem;
            padding: 4px 12px;
            border-radius: 8px;
        }

        /* Visual Comparison - Top Section */
        .match-visual-compare {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            margin: 0 auto 2.5rem;
            max-width: 800px;
            padding: 0 1rem;
        }

        .match-visual-item {
            flex: 1;
            max-width: 280px;
            text-align: center;
        }

        .match-visual-img-wrap {
            width: 200px;
            height: 200px;
            margin: 0 auto 1rem;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            border: 4px solid #fff;
            position: relative;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .match-visual-img-wrap:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 40px rgba(0,0,0,0.2);
        }

        .match-visual-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .match-visual-item .item-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 0.75rem;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .item-type-badge.lost-badge {
            background: #fff5f5;
            color: #dc3545;
        }
        .item-type-badge.found-badge {
            background: #f0fff4;
            color: #28a745;
        }

        .match-visual-item .item-name {
            font-weight: 700;
            font-size: 1.15rem;
            color: #1a1a1a;
        }

        /* Center Match Ring */
        .match-ring-center {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            width: 140px;
            margin: 0 1rem;
        }
        .match-ring-center svg {
            width: 120px;
            height: 120px;
            filter: drop-shadow(0 4px 10px rgba(0,0,0,0.12));
        }
        .match-ring-center .ring-text {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            line-height: 1;
        }
        .match-ring-center .ring-percent {
            font-size: 1.8rem;
            font-weight: 900;
        }
        .match-ring-center .ring-label {
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #999;
            margin-top: 3px;
        }
        .match-ring-center .connector-line {
            position: absolute;
            height: 3px;
            width: 25px;
            top: 50%;
            border-radius: 2px;
            opacity: 0.3;
        }
        .match-ring-center .connector-line.cl-left { left: -12px; }
        .match-ring-center .connector-line.cl-right { right: -12px; }

        /* Details Grid */
        .match-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto 2rem;
            padding: 0 1rem;
        }

        .match-detail-panel {
            background: rgba(255,255,255,0.9);
            border-radius: 18px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        .match-detail-panel:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            transform: translateY(-3px);
        }
        .match-detail-panel.lost-panel {
            border-top: 4px solid #dc3545;
        }
        .match-detail-panel.found-panel {
            border-top: 4px solid #28a745;
        }

        .panel-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }
        .panel-header .panel-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
        }
        .panel-header .panel-title {
            font-weight: 800;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
        }

        .detail-row {
            margin-bottom: 1.25rem;
        }
        .detail-row .detail-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #aaa;
            margin-bottom: 4px;
            display: block;
        }
        .detail-row .detail-value {
            font-size: 1rem;
            font-weight: 500;
            color: #333;
            line-height: 1.5;
        }

        .reporter-info-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-top: 1rem;
        }
        .reporter-info-box .reporter-name {
            font-weight: 700;
            font-size: 1rem;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }
        .reporter-info-box .reporter-meta {
            font-size: 0.85rem;
            color: #666;
            line-height: 1.7;
        }
        .reporter-info-box .reporter-meta a {
            color: var(--primary-blue);
            font-weight: 600;
        }

        /* Back Button Area */
        .match-back-area {
            text-align: center;
            padding: 1rem;
            margin-bottom: 2rem;
        }
        .match-back-area .btn {
            padding: 0.7rem 2rem;
            border-radius: 12px;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .match-visual-compare {
                flex-direction: column;
                gap: 1rem;
            }
            .match-ring-center {
                margin: 0.5rem 0;
            }
            .match-ring-center .connector-line {
                display: none;
            }
            .match-details-grid {
                grid-template-columns: 1fr;
            }
            .match-visual-img-wrap {
                width: 160px;
                height: 160px;
            }
        }
    </style>
</head>

<body class="report-bg">
    <nav class="navbar">
        <div class="nav-left" style="display:flex; align-items:center; gap:16px;">
            <a href="index.html" class="brand"><img src="assets/images/logo.png" alt="FindIt Logo" style="height:40px; width:auto;" /></a>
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
            <img src="assets/images/5.png" alt="User Avatar" class="nav-avatar" style="width:40px;height:40px;border-radius:50%;object-fit:cover; border:2px solid #fff;" />
            <a href="logout.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Logout</a>
        </div>
    </nav>

    <main class="container mt-4">
        <div class="dashboard-glass-container">
            <!-- Hero / Title -->
            <div class="match-detail-hero">
                <h1>🔍 AI Match Details</h1>
                <p class="match-subtitle">Our AI system detected a potential match between these two items</p>
            </div>

            <!-- Status Banner -->
            <div class="match-status-banner" style="background: <?php echo $color; ?>15; border: 2px solid <?php echo $color; ?>44;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="<?php echo $color; ?>" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                <span class="status-label" style="color: <?php echo $color; ?>;"><?php echo $status_text; ?></span>
                <span class="status-prob" style="background: <?php echo $color; ?>22; color: <?php echo $color; ?>;"><?php echo number_format($percent, 1); ?>% Probability</span>
            </div>

            <!-- Visual Image Comparison -->
            <div class="match-visual-compare">
                <!-- Lost Item Image -->
                <div class="match-visual-item">
                    <span class="item-type-badge lost-badge">
                        <span style="width:8px;height:8px;background:#dc3545;border-radius:50%;display:inline-block;"></span>
                        Lost Item
                    </span>
                    <div class="match-visual-img-wrap" style="border-color: #dc354522;">
                        <img src="<?php echo htmlspecialchars($lost_img); ?>" alt="Lost: <?php echo htmlspecialchars($lost_item['title']); ?>" />
                    </div>
                    <div class="item-name"><?php echo htmlspecialchars($lost_item['title']); ?></div>
                </div>

                <!-- Match Percentage Ring -->
                <div class="match-ring-center">
                    <svg viewBox="0 0 120 120">
                        <circle cx="60" cy="60" r="54" fill="none" stroke="#e0e0e0" stroke-width="8" />
                        <circle cx="60" cy="60" r="54" fill="none" stroke="<?php echo $color; ?>" stroke-width="8"
                            stroke-dasharray="<?php echo $circumference; ?>" 
                            stroke-dashoffset="<?php echo $dash_offset; ?>"
                            stroke-linecap="round"
                            transform="rotate(-90 60 60)" />
                    </svg>
                    <div class="ring-text">
                        <span class="ring-percent" style="color: <?php echo $color; ?>;"><?php echo number_format($percent, 0); ?>%</span>
                        <span class="ring-label">Match</span>
                    </div>
                    <div class="connector-line cl-left" style="background: <?php echo $color; ?>;"></div>
                    <div class="connector-line cl-right" style="background: <?php echo $color; ?>;"></div>
                </div>

                <!-- Found Item Image -->
                <div class="match-visual-item">
                    <span class="item-type-badge found-badge">
                        <span style="width:8px;height:8px;background:#28a745;border-radius:50%;display:inline-block;"></span>
                        Found Item
                    </span>
                    <div class="match-visual-img-wrap" style="border-color: #28a74522;">
                        <img src="<?php echo htmlspecialchars($found_img); ?>" alt="Found: <?php echo htmlspecialchars($found_item['title']); ?>" />
                    </div>
                    <div class="item-name"><?php echo htmlspecialchars($found_item['title']); ?></div>
                </div>
            </div>

            <!-- Detailed Info Side by Side -->
            <div class="match-details-grid">
                <!-- Lost Item Details Panel -->
                <div class="match-detail-panel lost-panel">
                    <div class="panel-header">
                        <span class="panel-dot" style="background: #dc3545;"></span>
                        <span class="panel-title">Lost Item Details</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Item Name</span>
                        <span class="detail-value"><?php echo htmlspecialchars($lost_item['title']); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Description</span>
                        <span class="detail-value"><?php echo nl2br(htmlspecialchars($lost_item['description'])); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">📍 Location Lost</span>
                        <span class="detail-value"><?php echo htmlspecialchars($lost_item['location']); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">📅 Date Lost</span>
                        <span class="detail-value"><?php echo date('F d, Y', strtotime($lost_item['date'])); ?></span>
                    </div>

                    <div class="reporter-info-box">
                        <div class="reporter-name">👤 Reported by: <?php echo htmlspecialchars($lost_item['reporter_name'] ?? 'Unknown'); ?></div>
                        <div class="reporter-meta">
                            <?php if (!empty($lost_item['reporter_faculty'])): ?>
                                <div><strong>Department:</strong> <?php echo htmlspecialchars($lost_item['reporter_faculty']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($lost_item['reporter_reg'])): ?>
                                <div><strong>Reg No:</strong> <?php echo htmlspecialchars($lost_item['reporter_reg']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($lost_item['reporter_phone'])): ?>
                                <div><strong>Contact:</strong> <a href="tel:<?php echo htmlspecialchars($lost_item['reporter_phone']); ?>"><?php echo htmlspecialchars($lost_item['reporter_phone']); ?></a></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Found Item Details Panel -->
                <div class="match-detail-panel found-panel">
                    <div class="panel-header">
                        <span class="panel-dot" style="background: #28a745;"></span>
                        <span class="panel-title">Found Item Details</span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Item Name</span>
                        <span class="detail-value"><?php echo htmlspecialchars($found_item['title']); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Description</span>
                        <span class="detail-value"><?php echo nl2br(htmlspecialchars($found_item['description'])); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">📍 Location Found</span>
                        <span class="detail-value"><?php echo htmlspecialchars($found_item['location']); ?></span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">📅 Date Found</span>
                        <span class="detail-value"><?php echo date('F d, Y', strtotime($found_item['date'])); ?></span>
                    </div>

                    <div class="reporter-info-box">
                        <div class="reporter-name">👤 Reported by: <?php echo htmlspecialchars($found_item['reporter_name'] ?? 'Unknown'); ?></div>
                        <div class="reporter-meta">
                            <?php if (!empty($found_item['reporter_faculty'])): ?>
                                <div><strong>Department:</strong> <?php echo htmlspecialchars($found_item['reporter_faculty']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($found_item['reporter_reg'])): ?>
                                <div><strong>Reg No:</strong> <?php echo htmlspecialchars($found_item['reporter_reg']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($found_item['reporter_phone'])): ?>
                                <div><strong>Contact:</strong> <a href="tel:<?php echo htmlspecialchars($found_item['reporter_phone']); ?>"><?php echo htmlspecialchars($found_item['reporter_phone']); ?></a></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back to Dashboard -->
            <div class="match-back-area">
                <a href="dashboard.php" class="btn btn-primary" style="background: <?php echo $color; ?>; border: none; padding: 0.8rem 2.5rem; border-radius: 12px; font-size: 1rem;">← Back to Dashboard</a>
            </div>
        </div>
    </main>

    <footer style="background: none; border: none; color: #fff;">
        <p>&copy; 2026 FindIt Lost & Found. All rights reserved.</p>
    </footer>

    <script src="assets/js/script.js?v=2.3"></script>
</body>
</html>
