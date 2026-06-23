<?php
// admin/update_status.php
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';
$conn = getConnection();

$id = (int)$_GET['id'];
$status = mysqli_real_escape_string($conn, $_GET['status']);

$query = "UPDATE bookings SET status='$status' WHERE id=$id";
if(mysqli_query($conn, $query)) {
    header('Location: dashboard.php?success=1');
} else {
    header('Location: dashboard.php?error=1');
}
?>