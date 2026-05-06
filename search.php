<?php
session_start();
include 'db.php';

// No-cache headers — browser will always fetch fresh copy
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';

// Determine filter type
$type_filter = isset($_GET['type']) ? $_GET['type'] : 'all';
$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';

// Fetch lost items
$lost_items = [];
$found_items = [];

if ($type_filter == 'all' || $type_filter == 'lost') {
    $sql_lost = "SELECT l.*, u.name as reporter_name FROM lost_items l LEFT JOIN users u ON l.user_id = u.id";
    if (!empty($search_query)) {
        $sq = mysqli_real_escape_string($conn, $search_query);
        $sql_lost .= " WHERE l.title LIKE '%$sq%' OR l.description LIKE '%$sq%' OR l.location LIKE '%$sq%'";
    }
    $sql_lost .= " ORDER BY l.id DESC";
    $result_lost = mysqli_query($conn, $sql_lost);
    if ($result_lost) {
        while ($row = mysqli_fetch_assoc($result_lost)) {
            $row['item_type'] = 'lost';
            $lost_items[] = $row;
        }
    }
}

if ($type_filter == 'all' || $type_filter == 'found') {
    $sql_found = "SELECT f.*, u.name as reporter_name FROM found_items f LEFT JOIN users u ON f.user_id = u.id";
    if (!empty($search_query)) {
        $sq = mysqli_real_escape_string($conn, $search_query);
        $sql_found .= " WHERE f.title LIKE '%$sq%' OR f.description LIKE '%$sq%' OR f.location LIKE '%$sq%'";
    }
    $sql_found .= " ORDER BY f.id DESC";
    $result_found = mysqli_query($conn, $sql_found);
    if ($result_found) {
        while ($row = mysqli_fetch_assoc($result_found)) {
            $row['item_type'] = 'found';
            $found_items[] = $row;
        }
    }
}

// Merge and sort all items by date desc
$all_items = array_merge($lost_items, $found_items);
usort($all_items, function($a, $b) {
    return strtotime($b['date'] ?? '0') - strtotime($a['date'] ?? '0');
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Items - FindIt</title>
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
                <li><a href="search.php?type=lost" <?php echo ($type_filter=='lost')?'class="active"':''; ?>>Lost</a></li>
                <li><a href="report-lost.php">Report Lost</a></li>
                <li><a href="search.php?type=found" <?php echo ($type_filter=='found')?'class="active"':''; ?>>Found</a></li>
                <li><a href="report-found.php">Report Found</a></li>
            </ul>
        </div>
        <div class="nav-right" style="display:flex; align-items:center; gap:12px;">
            <?php if ($is_logged_in): ?>
                <a href="profile.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Add Profile</a>
                <span style="color: #fff; font-size: 0.9rem;">Welcome, <?php echo htmlspecialchars($user_name); ?></span>
                <img src="assets/images/5.png" alt="User Avatar" class="nav-avatar" style="width:40px;height:40px;border-radius:50%;object-fit:cover; border:2px solid #fff;"/>
                <a href="logout.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Login</a>
                <a href="register.php" class="btn btn-primary" style="padding:0.3rem 1rem;">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container mt-4">
        <div class="dashboard-glass-container">
            <div class="mb-2">
                <h2 style="color: #002d5a;"><?php 
                    if ($type_filter == 'lost') echo 'Lost Items';
                    else if ($type_filter == 'found') echo 'Found Items';
                    else echo 'Search Database';
                ?></h2>
                <p style="color: #333; font-weight: 500;">Browse through reported lost and found items.</p>
            </div>



            <div class="items-grid" style="margin-top: 2rem;">
                <?php if (count($all_items) > 0): ?>
                    <?php foreach ($all_items as $item): ?>
                        <div class="item-card" style="background: rgba(255,255,255,0.9); border-radius: 12px; border: 1px solid rgba(0,0,0,0.1); display: flex; flex-direction: column;">
                            <img src="<?php echo !empty($item['image']) ? htmlspecialchars($item['image']) : 'assets/images/' . ($item['item_type'] == 'lost' ? '3.png' : '4.png'); ?>" alt="Item" class="item-img" style="height: 180px; object-fit: cover; width: 100%;">
                            <div class="item-details" style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                                <span class="badge <?php echo $item['item_type']; ?>"><?php echo ucfirst($item['item_type']); ?></span>
                                <h3 style="margin-top: 0.5rem; color: #333;"><?php echo htmlspecialchars($item['title']); ?></h3>
                                <p class="item-meta" style="color: #666; font-size: 0.9rem; margin-bottom: 1rem;">
                                    <strong>Loc:</strong> <?php echo htmlspecialchars($item['location']); ?><br>
                                    <strong>Date:</strong> <?php echo htmlspecialchars($item['date']); ?>
                                </p>
                                <a href="view-item.php?id=<?php echo $item['id']; ?>&type=<?php echo $item['item_type']; ?>" class="btn btn-secondary btn-block" style="margin-top: auto;">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state" style="grid-column: 1/-1; padding: 3rem; background: rgba(255,255,255,0.5); border-radius: 20px; text-align: center;">
                        <h3 style="color: #002d5a;">No items found</h3>
                        <p style="color: #333;">No items found <?php echo !empty($search_query) ? 'matching "'.htmlspecialchars($search_query).'"' : 'yet'; ?>.</p>
                        <div style="margin-top: 1.5rem;">
                            <a href="report-lost.php" class="btn btn-primary" style="margin-right: 0.5rem;">Report Lost</a>
                            <a href="report-found.php" class="btn btn-secondary">Report Found</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 FindIt Lost & Found. All rights reserved.</p>
    </footer>

    <script src="assets/js/script.js?v=2.2"></script>
</body>
</html>
