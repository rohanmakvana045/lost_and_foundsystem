<?php
session_start();
include 'db.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';

$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$type || !$id) {
    echo "<script>alert('Invalid Request'); window.location.href='search.php';</script>";
    exit();
}

$table = ($type == 'lost') ? 'lost_items' : 'found_items';
$sql = "SELECT t.*, u.name as reporter_name, u.phone as reporter_phone, u.faculty as reporter_faculty, u.register_number as reporter_reg, u.user_type as reporter_type 
        FROM $table t 
        LEFT JOIN users u ON t.user_id = u.id 
        WHERE t.id = $id";

$result = mysqli_query($conn, $sql);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    echo "<script>alert('Item not found'); window.location.href='search.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Item - FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .view-container {
            max-width: 800px;
            margin: 2rem auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        .view-image {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            background-image: linear-gradient(45deg, <?php echo ($type=='lost') ? '#e6f2ff, #b3d7ff' : '#d4edda, #c3e6cb'; ?>);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }
        .view-details h1 { margin-bottom: 0.5rem; }
        .info-group { margin-bottom: 1.5rem; }
        .info-label { font-weight: 600; color: var(--text-muted); display: block; font-size: 0.9rem; }
        .info-value { font-size: 1.1rem; color: var(--text-dark); }
        .reporter-card {
            background: var(--light-blue);
            padding: 1rem;
            border-radius: 8px;
            margin-top: 2rem;
        }
        @media (max-width: 768px) {
            .view-container { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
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
            <?php if ($is_logged_in): ?>
                <a href="profile.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Add Profile</a>
                <a href="logout.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-secondary" style="padding:0.3rem 1rem;">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <main>
        <div class="view-container">
            <div class="view-image" style="overflow: hidden;">
                <?php if (!empty($item['image'])): ?>
                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Item Image" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                    <?php echo ($type=='lost') ? '🔍' : '📦'; ?>
                <?php endif; ?>
            </div>
            <div class="view-details">
                <span class="badge <?php echo $type; ?> mb-1"><?php echo ucfirst($type); ?> Item</span>
                <h1><?php echo htmlspecialchars($item['title']); ?></h1>
                
                <div class="info-group">
                    <span class="info-label">Description</span>
                    <p class="info-value"><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                </div>

                <div class="info-group">
                    <span class="info-label">Location <?php echo ucfirst($type); ?></span>
                    <span class="info-value"><?php echo htmlspecialchars($item['location']); ?></span>
                </div>

                <div class="info-group">
                    <span class="info-label">Date <?php echo ucfirst($type); ?></span>
                    <span class="info-value"><?php echo date('F d, Y', strtotime($item['date'])); ?></span>
                </div>

                <div class="reporter-card">
                    <span class="info-label">Reported By</span>
                    <strong class="info-value"><?php echo htmlspecialchars($item['reporter_name'] ?? 'Unknown User'); ?></strong>
                    
                    <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #555;">
                        <div><strong>Role:</strong> <?php echo ucfirst(htmlspecialchars($item['reporter_type'] ?? 'student')); ?></div>
                        
                        <?php if (!empty($item['reporter_faculty'])): ?>
                            <div><strong>Department:</strong> <?php echo htmlspecialchars($item['reporter_faculty']); ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($item['reporter_reg'])): ?>
                            <div><strong>Reg No:</strong> <?php echo htmlspecialchars($item['reporter_reg']); ?></div>
                        <?php endif; ?>
                        
                        <div style="margin-top: 0.4rem;">
                            <strong>Contact:</strong> 
                            <?php 
                            if (!empty($item['reporter_phone'])) {
                                echo '<a href="tel:'.htmlspecialchars($item['reporter_phone']).'">'.htmlspecialchars($item['reporter_phone']).'</a>';
                            } else {
                                echo '<span style="color:var(--text-light)">Not provided</span>';
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <a href="search.php" class="btn btn-secondary mt-2">Back to Search</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 FindIt Lost & Found. All rights reserved.</p>
    </footer>
    <script src="assets/js/script.js?v=2.2"></script>
</body>
</html>
