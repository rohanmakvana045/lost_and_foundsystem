<?php
include 'db.php';

$lost_id = 13;
$f_id = 11;

$lost_query = "SELECT * FROM lost_items WHERE id = $lost_id";
$found_query = "SELECT * FROM found_items WHERE id = $f_id";

$lost = mysqli_fetch_assoc(mysqli_query($conn, $lost_query));
$found = mysqli_fetch_assoc(mysqli_query($conn, $found_query));

$title = $lost['title'];
$description = $lost['description'];
$location = $lost['location'];
$image_path = $lost['image'];

$f_title = $found['title'];
$f_desc = $found['description'];
$f_loc = $found['location'];
$f_image_path = $found['image'];

echo "Testing Match: $title vs $f_title\n";

similar_text(strtolower($title), strtolower($f_title), $title_sim);
similar_text(strtolower($description), strtolower($f_desc), $desc_sim);
$text_score = ($title_sim * 0.7) + ($desc_sim * 0.3);
echo "Text Score: $text_score\n";

$loc_bonus = (stripos($location, $f_loc) !== false || stripos($f_loc, $location) !== false) ? 10 : 0;
echo "Loc Bonus: $loc_bonus\n";

$img_score = 0;
if ($image_path && $f_image_path) {
    $abs_img_path = escapeshellarg(__DIR__ . '/' . $image_path);
    $f_image = escapeshellarg(__DIR__ . '/' . $f_image_path);
    $py_script = escapeshellarg(__DIR__ . '/image_match.py');
    
    $lib_path = escapeshellarg(__DIR__ . '/site-packages-local');
    $cmd = "PYTHONPATH=$lib_path /usr/bin/python3 $py_script $abs_img_path $f_image 2>&1";
    echo "Running Cmd: $cmd\n";
    $output = shell_exec($cmd);
    echo "Py Output: $output\n";
    $py_percent = floatval(trim($output));
    
    if ($py_percent > 0) {
        $img_score = $py_percent;
    }
}
echo "Img Score: $img_score\n";

if ($img_score > 0) {
    if ($img_score > 70) {
        $final_percent = max($img_score, ($text_score * 0.3) + ($img_score * 0.7)) + $loc_bonus;
    } else {
        $final_percent = ($text_score * 0.4) + ($img_score * 0.6) + $loc_bonus;
    }
} else {
    $final_percent = $text_score + $loc_bonus;
}

if ($final_percent > 100) $final_percent = 100;
echo "Final Percent: $final_percent\n";

if ($final_percent > 35) {
    echo "MATCH DETECTED!\n";
    $match_status = ($final_percent >= 80) ? 'Strong Match' : (($final_percent >= 60) ? 'Potential Match' : 'Visual Match');
    $match_sql = "INSERT INTO item_matches (lost_id, found_id, match_percent, status, lost_title, found_title) 
                  VALUES ($lost_id, $f_id, $final_percent, '$match_status', '" . mysqli_real_escape_string($conn, $title) . "', '" . mysqli_real_escape_string($conn, $f_title) . "')";
    if (mysqli_query($conn, $match_sql)) {
        echo "Match inserted successfully!\n";
    } else {
        echo "Match insertion failed: " . mysqli_error($conn) . "\n";
    }
} else {
    echo "NO MATCH (threshold too high)\n";
}
?>
