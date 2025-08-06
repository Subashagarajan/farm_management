<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'farmer') {
    header("location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $farmer_id = $_SESSION['user_id'];
    $feed_id = $_POST['feed_id'];
    $quantity_requested = $_POST['quantity_requested_kg'];

    $otp = rand(100000, 999999);
    $otp_expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    $stock_check_sql = "SELECT current_stock_kg FROM feeds WHERE feed_id = ?";
    $stmt_check = mysqli_prepare($link, $stock_check_sql);
    mysqli_stmt_bind_param($stmt_check, "i", $feed_id);
    mysqli_stmt_execute($stmt_check);
    $result_check = mysqli_stmt_get_result($stmt_check);
    $stock_data = mysqli_fetch_assoc($result_check);
    
    if ($stock_data['current_stock_kg'] < $quantity_requested) {
        header("location: ../farmer/index.php?error=Not enough stock available for this request.");
        exit;
    }
    
    $sql = "INSERT INTO feed_requests (farmer_id, feed_id, quantity_requested_kg, otp_code, otp_expiry) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "iidss", $farmer_id, $feed_id, $quantity_requested, $otp, $otp_expiry);
        if (mysqli_stmt_execute($stmt)) {
            $message = "Request Submitted!\nYour One-Time Password (OTP) is: " . $otp . "\nProvide this code to the admin to collect your feed. It expires in 10 minutes.";
            header("location: ../farmer/index.php?msg=" . urlencode($message));
        } else {
            header("location: ../farmer/index.php?error=Something went wrong. Please try again.");
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>