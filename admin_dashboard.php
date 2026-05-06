<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Fetch Stats
$total_users_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$total_users = mysqli_fetch_assoc($total_users_res)['count'];

$total_lost_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM lost_items");
$total_lost = mysqli_fetch_assoc($total_lost_res)['count'];

$total_found_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM found_items");
$total_found = mysqli_fetch_assoc($total_found_res)['count'];

$total_matches_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM item_matches");
$total_matches = mysqli_fetch_assoc($total_matches_res)['count'];

// Fetch Users
$users_res = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");

// Fetch Lost Items
$lost_res = mysqli_query($conn, "SELECT l.*, u.name as user_name FROM lost_items l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.date DESC");

// Fetch Found Items
$found_res = mysqli_query($conn, "SELECT f.*, u.name as user_name FROM found_items f LEFT JOIN users u ON f.user_id = u.id ORDER BY f.date DESC");

// Fetch Match Records
$matches_res = mysqli_query($conn, "
    SELECT m.*, 
           l.image as lost_image, l.title as lost_t,
           f.image as found_image, f.title as found_t
    FROM item_matches m
    JOIN lost_items l ON m.lost_id = l.id
    JOIN found_items f ON m.found_id = f.id
    ORDER BY m.match_percent DESC
");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | FindIt</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.2">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #0056b3;
            --bg-color: #f4f7fe;
        }
        body { background: var(--bg-color); font-family: 'Inter', sans-serif; display: flex; min-height: 100vh; margin: 0; }
        
        /* Sidebar */
        .sidebar { width: var(--sidebar-width); background: #fff; border-right: 1px solid #e0e7ff; position: fixed; height: 100vh; padding: 2rem 1.5rem; }
        .sidebar-brand { font-size: 1.5rem; font-weight: 800; color: var(--primary-color); margin-bottom: 2.5rem; display: flex; align-items: center; gap: 10px; }
        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu li { margin-bottom: 0.5rem; }
        .sidebar-menu a { display: flex; align-items: center; gap: 12px; padding: 0.8rem 1rem; color: #64748b; text-decoration: none; border-radius: 8px; transition: 0.2s; font-weight: 500; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #f0f4ff; color: var(--primary-color); }
        
        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 2rem 3rem; width: calc(100% - var(--sidebar-width)); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .admin-profile { display: flex; align-items: center; gap: 12px; }
        
        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 2.5rem; }
        .stat-card { background: #fff; padding: 1.5rem; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .icon-users { background: #e0f2fe; color: #0369a1; }
        .icon-lost { background: #fee2e2; color: #b91c1c; }
        .icon-found { background: #dcfce7; color: #15803d; }
        .icon-match { background: #fef9c3; color: #a16207; }
        .stat-info h3 { margin: 0; font-size: 1.5rem; font-weight: 700; color: #1e293b; }
        .stat-info p { margin: 0; font-size: 0.9rem; color: #64748b; }
        
        /* Data Section */
        .data-section { background: #fff; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); padding: 1.5rem; margin-bottom: 2rem; overflow-x: auto; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .section-title { font-size: 1.1rem; font-weight: 700; color: #1e293b; }
        
        /* Table */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 1rem; border-bottom: 1px solid #f1f5f9; color: #64748b; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 1rem; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; color: #334155; vertical-align: middle; }
        .item-thumb { width: 40px; height: 40px; border-radius: 6px; object-fit: cover; }
        .match-badge { padding: 4px 8px; border-radius: 6px; font-weight: 600; font-size: 0.8rem; }
        .badge-high { background: #dcfce7; color: #15803d; }
        .badge-med { background: #fef9c3; color: #a16207; }
        .badge-low { background: #fee2e2; color: #b91c1c; }
        
        /* Actions */
        .btn-action { padding: 6px 12px; border-radius: 6px; border: none; cursor: pointer; font-size: 0.85rem; font-weight: 500; transition: 0.2s; }
        .btn-delete { background: #fee2e2; color: #b91c1c; }
        .btn-delete:hover { background: #fecaca; }
        .btn-approve { background: #dcfce7; color: #15803d; }
        .btn-approve:hover { background: #bbf7d0; }

        .image-compare { display: flex; align-items: center; gap: 8px; }
        .image-compare img { width: 50px; height: 50px; border-radius: 4px; object-fit: cover; border: 1px solid #eee; }
        
        @media (max-width: 1024px) {
            .sidebar { width: 80px; padding: 2rem 0.5rem; }
            .sidebar-brand span, .sidebar-menu a span { display: none; }
            .main-content { margin-left: 80px; width: calc(100% - 80px); }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-search-location"></i>
            <span>FindIt Admin</span>
        </div>
        <ul class="sidebar-menu">
            <li><a href="#overview" class="active"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
            <li><a href="#users"><i class="fas fa-users"></i> <span>Users</span></a></li>
            <li><a href="#lost"><i class="fas fa-box-open"></i> <span>Lost Items</span></a></li>
            <li><a href="#found"><i class="fas fa-hand-holding-heart"></i> <span>Found Items</span></a></li>
            <li><a href="#matches"><i class="fas fa-robot"></i> <span>AI Matches</span></a></li>
            <li style="margin-top: 2rem;"><a href="admin_logout.php" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="header">
            <h1 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Overview</h1>
            <div class="admin-profile">
                <span style="font-weight: 600;"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                <div style="width: 40px; height: 40px; background: #ddd; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </header>

        <!-- Stats -->
        <section class="stats-grid" id="overview">
            <div class="stat-card">
                <div class="stat-icon icon-users"><i class="fas fa-users"></i></div>
                <div class="stat-info"><h3><?php echo $total_users; ?></h3><p>Total Users</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-lost"><i class="fas fa-folder-open"></i></div>
                <div class="stat-info"><h3><?php echo $total_lost; ?></h3><p>Lost Reports</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-found"><i class="fas fa-hand-holding"></i></div>
                <div class="stat-info"><h3><?php echo $total_found; ?></h3><p>Found Items</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-match"><i class="fas fa-check-double"></i></div>
                <div class="stat-info"><h3><?php echo $total_matches; ?></h3><p>AI Matches</p></div>
            </div>
        </section>

        <!-- Claims Verification Section -->
        <section class="data-section" id="verification">
            <div class="section-header">
                <h2 class="section-title"><i class="fas fa-shield-alt" style="color: #0ea5e9;"></i> Claims Verification Center</h2>
                <span class="match-badge badge-med">Pending Actions</span>
            </div>
            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 1.5rem;">Review AI-detected matches and manual claims to verify ownership.</p>
            <table>
                <thead>
                    <tr>
                        <th>Item Details</th>
                        <th>Comparison</th>
                        <th>Match Score</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($matches_res, 0); // Reset pointer
                    $found_pending = false;
                    while($m = mysqli_fetch_assoc($matches_res)): 
                        if($m['status'] === 'Pending' && (float)$m['match_percent'] >= 70):
                            $found_pending = true;
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($m['lost_t']); ?></strong><br>
                            <small>Matches: <?php echo htmlspecialchars($m['found_t']); ?></small>
                        </td>
                        <td>
                            <div class="image-compare">
                                <img src="uploads/<?php echo $m['lost_image']; ?>" onerror="this.src='assets/images/placeholder.png'">
                                <img src="uploads/<?php echo $m['found_image']; ?>" onerror="this.src='assets/images/placeholder.png'">
                            </div>
                        </td>
                        <td>
                            <span class="match-badge badge-high"><?php echo number_format($m['match_percent'], 1); ?>%</span>
                        </td>
                        <td>
                            <a href="admin_actions.php?type=match&action=approve&id=<?php echo $m['id']; ?>" class="btn-action btn-approve">Verify & Link</a>
                            <a href="admin_actions.php?type=match&action=reject&id=<?php echo $m['id']; ?>" class="btn-action btn-delete">Reject</a>
                        </td>
                    </tr>
                    <?php 
                        endif;
                    endwhile; 
                    if(!$found_pending):
                    ?>
                    <tr><td colspan="4" style="text-align:center; padding: 2rem; color: #94a3b8;">No high-probability matches pending verification.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- Matches Table -->
        <section class="data-section" id="matches">
            <div class="section-header">
                <h2 class="section-title">AI Match Records</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Lost / Found Comparison</th>
                        <th>Match %</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($m = mysqli_fetch_assoc($matches_res)): ?>
                    <tr>
                        <td>
                            <div class="image-compare">
                                <div title="Lost: <?php echo htmlspecialchars($m['lost_t']); ?>">
                                    <img src="uploads/<?php echo $m['lost_image']; ?>" onerror="this.src='assets/images/placeholder.png'">
                                    <small style="display:block; font-size:0.7rem; color:#666;">Lost</small>
                                </div>
                                <i class="fas fa-exchange-alt" style="color: #cbd5e1;"></i>
                                <div title="Found: <?php echo htmlspecialchars($m['found_t']); ?>">
                                    <img src="uploads/<?php echo $m['found_image']; ?>" onerror="this.src='assets/images/placeholder.png'">
                                    <small style="display:block; font-size:0.7rem; color:#666;">Found</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php 
                                $p = (float)$m['match_percent'];
                                $cls = $p > 80 ? 'badge-high' : ($p > 50 ? 'badge-med' : 'badge-low');
                            ?>
                            <span class="match-badge <?php echo $cls; ?>"><?php echo number_format($p, 1); ?>%</span>
                        </td>
                        <td><span style="color: #64748b;"><?php echo $m['status']; ?></span></td>
                        <td>
                            <a href="admin_actions.php?type=match&action=approve&id=<?php echo $m['id']; ?>" class="btn-action btn-approve" onclick="return confirm('Approve this match?')">Approve</a>
                            <a href="admin_actions.php?type=match&action=delete&id=<?php echo $m['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Remove match record?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <!-- Users Table -->
        <section class="data-section" id="users">
            <div class="section-header"><h2 class="section-title">Registered Users</h2></div>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Reg. No</th>
                        <th>Phone</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_assoc($users_res)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($u['name']); ?></strong><br><small><?php echo htmlspecialchars($u['username']); ?></small></td>
                        <td><?php echo ucfirst($u['user_type']); ?></td>
                        <td><?php echo htmlspecialchars($u['register_number']); ?></td>
                        <td><?php echo htmlspecialchars($u['phone']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                        <td>
                            <a href="admin_actions.php?type=user&action=delete&id=<?php echo $u['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Permanently delete user?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <!-- Lost Items -->
        <section class="data-section" id="lost">
            <div class="section-header"><h2 class="section-title">Lost Item Reports</h2></div>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Reported By</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($l = mysqli_fetch_assoc($lost_res)): ?>
                    <tr>
                        <td><img src="uploads/<?php echo $l['image']; ?>" class="item-thumb" onerror="this.src='assets/images/placeholder.png'"></td>
                        <td><strong><?php echo htmlspecialchars($l['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($l['user_name'] ?? 'Unknown'); ?></td>
                        <td><?php echo date('M d, Y', strtotime($l['date'])); ?></td>
                        <td>
                            <a href="admin_actions.php?type=lost&action=delete&id=<?php echo $l['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this report?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <!-- Found Items -->
        <section class="data-section" id="found">
            <div class="section-header"><h2 class="section-title">Found Item Reports</h2></div>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Found By</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($f = mysqli_fetch_assoc($found_res)): ?>
                    <tr>
                        <td><img src="uploads/<?php echo $f['image']; ?>" class="item-thumb" onerror="this.src='assets/images/placeholder.png'"></td>
                        <td><strong><?php echo htmlspecialchars($f['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($f['user_name'] ?? 'Unknown'); ?></td>
                        <td><?php echo date('M d, Y', strtotime($f['date'])); ?></td>
                        <td>
                            <a href="admin_actions.php?type=found&action=delete&id=<?php echo $f['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Delete this report?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

    </main>

    <script>
        // Simple active menu switcher
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelectorAll('.sidebar-menu a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
