<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $user_id = $_SESSION['user_id'];

    $image_path = NULL;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES['image']['name'];
        $filetype = $_FILES['image']['type'];
        $filesize = $_FILES['image']['size'];

        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if (!array_key_exists($ext, $allowed)) die("Error: Please select a valid file format.");

        $maxsize = 5 * 1024 * 1024;
        if ($filesize > $maxsize) die("Error: File size is larger than the allowed limit.");

        if (in_array($filetype, $allowed)) {
            $new_filename = uniqid() . "." . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $new_filename)) {
                $image_path = "uploads/" . $new_filename;
            } else {
                echo "Error: There was a problem uploading your file. Please try again."; 
            }
        } else {
            echo "Error: There was a problem uploading your file. Please try again.";
        }
    }

    $image_query_val = $image_path ? "'$image_path'" : "NULL";
    $sql = "INSERT INTO found_items (title, description, location, date, image, user_id) 
            VALUES ('$title', '$description', '$location', '$date', $image_query_val, '$user_id')";

    if (mysqli_query($conn, $sql)) {
        $found_id = mysqli_insert_id($conn);
        
        // --- IMPROVED AI MATCHING LOGIC (Text + Image) ---
        $lost_query = "SELECT id, image, title, description, location FROM lost_items";
        $lost_res = mysqli_query($conn, $lost_query);
        
        if ($lost_res) {
            while($lost = mysqli_fetch_assoc($lost_res)) {
                $l_id = $lost['id'];
                $l_title = mysqli_real_escape_string($conn, $lost['title']);
                $l_desc = $lost['description'];
                $l_loc = $lost['location'];
                
                // 1. Text Similarity (Title & Description)
                $l_title_clean = strtolower($l_title);
                $f_title_clean = strtolower($title);
                
                // Use Levenshtein for better typo handling
                $max_len = max(strlen($l_title_clean), strlen($f_title_clean));
                if ($max_len > 0) {
                    $lev = levenshtein($l_title_clean, $f_title_clean);
                    $title_sim = (1 - ($lev / $max_len)) * 100;
                } else {
                    $title_sim = 0;
                }
                
                similar_text(strtolower($description), strtolower($l_desc), $desc_sim);
                $text_score = ($title_sim * 0.8) + ($desc_sim * 0.2);
                
                // 2. Location matching (Bonus)
                $loc_bonus = (stripos($location, $l_loc) !== false || stripos($l_loc, $location) !== false) ? 10 : 0;
                
                $img_score = -1; // -1 means no image matching attempted
                // 3. Image Matching (if both have images)
                if ($image_path && $lost['image']) {
                    $abs_img_path = escapeshellarg(__DIR__ . '/' . $image_path);
                    $l_image = escapeshellarg(__DIR__ . '/' . $lost['image']);
                    $py_script = escapeshellarg(__DIR__ . '/image_match.py');
                    
                    $cmd = "cd / && /usr/bin/python3 $py_script $abs_img_path $l_image 2>&1";
                    $output = shell_exec($cmd);
                    $img_score = floatval(trim($output));
                }
                
                // Final Weighted Score Logic
                if ($img_score >= 0) {
                    // CASE A: Both items have images - IMAGE IS KING
                    if ($img_score > 80) {
                        $final_percent = max($img_score, ($text_score * 0.2) + ($img_score * 0.8)) + $loc_bonus;
                    } elseif ($img_score < 30) {
                        // Image mismatch penalty
                        $final_percent = ($img_score * 0.7) + ($text_score * 0.3) + ($loc_bonus * 0.5);
                    } else {
                        $final_percent = ($img_score * 0.6) + ($text_score * 0.4) + $loc_bonus;
                    }
                } else {
                    $final_percent = min(95, $text_score + $loc_bonus);
                }
                
                if ($final_percent > 100) $final_percent = 100;

                // Lowered threshold from 65 to 50 to be more inclusive of visual matches
                if ($final_percent > 50) {
                    $match_status = ($final_percent >= 80) ? 'Strong Match' : (($final_percent >= 60) ? 'Potential Match' : 'Visual Match');
                    $match_sql = "INSERT INTO item_matches (lost_id, found_id, match_percent, status, lost_title, found_title) 
                                  VALUES ($l_id, $found_id, $final_percent, '$match_status', '$l_title', '$title')";
                    mysqli_query($conn, $match_sql);
                }
            }
        }
        // -------------------------

        echo "<script>alert('Found item reported successfully!'); window.location.href='search.php?type=found';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
