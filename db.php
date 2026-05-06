<?php
// Session handling is managed in individual scripts.
// Removed automatic session_start to avoid duplicate notices.
/**
 * FindIt - Database Connection Configuration
 * ============================================
 * This file handles database connectivity for both:
 *   1. LOCAL development (XAMPP/localhost)
 *   2. LIVE deployment (InfinityFree hosting)
 * 
 * How to use: Simply set $environment to 'local' or 'live'
 */

// ==========================================
// ⚙️ SET YOUR ENVIRONMENT HERE
// Change to 'local' for XAMPP, 'live' for InfinityFree
// ==========================================
$environment = 'local';

if ($environment === 'live') {
    // ==========================================
    // 🌐 InfinityFree Hosting Credentials
    // ==========================================
    $host     = "sql213.infinityfree.com";
    $username = "if0_41697134";
    $password = "placeholder_password";  // ← Replace with your actual InfinityFree MySQL password
    $database = "if0_41697134_findit_db";
} else {
    // ==========================================
    // 💻 Local XAMPP Development Credentials
    // ==========================================
    $host     = "localhost";
    $username = "root";
    $password = "";
    $database = "findit_db";
}

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Connection error handling
if (!$conn) {
    // In production, don't expose detailed error messages
    if ($environment === 'live') {
        die("<div style='font-family:Inter,sans-serif; text-align:center; padding:60px 20px;'>
                <h2 style='color:#d32f2f;'>⚠️ Database Connection Failed</h2>
                <p style='color:#666; margin-top:10px;'>We're experiencing technical difficulties. Please try again later.</p>
                <a href='index.html' style='display:inline-block; margin-top:20px; padding:10px 24px; background:#0056b3; color:#fff; border-radius:8px; text-decoration:none;'>← Go Home</a>
             </div>");
    } else {
        die("Connection failed: " . mysqli_connect_error());
    }
}

// Set charset to UTF-8 for proper encoding (emoji, special characters)
mysqli_set_charset($conn, "utf8mb4");
?>
