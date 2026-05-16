<?php
session_start();
include 'includes/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $s_id = $_GET['id'];
    $u_id = $_SESSION['user_id'];

    // Cek apakah sudah pernah disimpan
    $check = mysqli_query($conn, "SELECT * FROM bookmarks WHERE user_id='$u_id' AND sponsor_id='$s_id'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO bookmarks (user_id, sponsor_id) VALUES ('$u_id', '$s_id')");
    }
    header("Location: dashboard.php?msg=saved");
}
?>