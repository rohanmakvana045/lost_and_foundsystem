<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    die('Unauthorized');
}

$admin_id = $_SESSION['admin_id'];
$type = $_GET['type'] ?? '';
$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (!$id || !$type || !$action) {
    header('Location: admin_dashboard.php');
    exit();
}

$success = false;
$msg = "";

switch ($type) {
    case 'user':
        if ($action === 'delete') {
            $success = mysqli_query($conn, "DELETE FROM users WHERE id = $id");
            $msg = "Deleted user ID: $id";
        }
        break;
    case 'lost':
        if ($action === 'delete') {
            $success = mysqli_query($conn, "DELETE FROM lost_items WHERE id = $id");
            $msg = "Deleted lost item report ID: $id";
        }
        break;
    case 'found':
        if ($action === 'delete') {
            $success = mysqli_query($conn, "DELETE FROM found_items WHERE id = $id");
            $msg = "Deleted found item report ID: $id";
        }
        break;
    case 'match':
        if ($action === 'delete') {
            $success = mysqli_query($conn, "DELETE FROM item_matches WHERE id = $id");
            $msg = "Deleted match record ID: $id";
        } elseif ($action === 'approve') {
            $success = mysqli_query($conn, "UPDATE item_matches SET status = 'Approved' WHERE id = $id");
            $msg = "Approved match ID: $id";
        }
        break;
}

if ($success) {
    // Log the action
    $msgEsc = mysqli_real_escape_string($conn, $msg);
    mysqli_query($conn, "INSERT INTO admin_logs (admin_id, action, details) VALUES ($admin_id, '$action', '$msgEsc')");
    
    // Log in report_actions
    mysqli_query($conn, "INSERT INTO report_actions (admin_id, report_type, report_id, action) VALUES ($admin_id, '$type', $id, '$action')");
    
    echo "<script>alert('Action completed successfully'); window.location.href='admin_dashboard.php';</script>";
} else {
    echo "<script>alert('Failed to perform action'); window.location.href='admin_dashboard.php';</script>";
}
?>
