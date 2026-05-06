<?php
session_start();
include 'db.php';
$res = mysqli_query($conn, "SELECT id, username FROM admin_users");
while($row = mysqli_fetch_assoc($res)){
    echo 'ID: '.$row['id'].' Username: '.$row['username']."\n";
}
?>
