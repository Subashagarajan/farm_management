<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
    header("location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['request_id'];
    $submitted_otp = $_POST['otp'];

    $sql = "SELECT feed_id, quantity_requested_kg, otp_code, otp_expiry FROM feed_requests WHERE request_id = ? AND request_status = 'pending'";
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $request_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $request = mysqli_fetch_assoc($result);

        if ($request) {
            if (strtotime($request['otp_expiry']) < time()) {
                mysqli_query($link, "UPDATE feed_requests SET request_status = 'expired' WHERE request_id = $request_id");
                header("location: ../admin/index.php?error=OTP has expired for this request.");
                exit;
            }

            if ($request['otp_code'] === $submitted_otp) {
                mysqli_begin_transaction($link);
                try {
                    $update_request_sql = "UPDATE feed_requests SET request_status = 'verified' WHERE request_id = ?";
                    $stmt_update = mysqli_prepare($link, $update_request_sql);
                    mysqli_stmt_bind_param($stmt_update, "i", $request_id);
                    mysqli_stmt_execute($stmt_update);

                    $update_stock_sql = "UPDATE feeds SET current_stock_kg = current_stock_kg - ? WHERE feed_id = ?";
                    $stmt_stock = mysqli_prepare($link, $update_stock_sql);
                    mysqli_stmt_bind_param($stmt_stock, "di", $request['quantity_requested_kg'], $request['feed_id']);
                    mysqli_stmt_execute($stmt_stock);

                    mysqli_commit($link);
                    header("location: ../admin/index.php?msg=Verification successful! Feed collected and stock updated.");
                } catch (mysqli_sql_exception $exception) {
                    mysqli_rollback($link);
                    header("location: ../admin/index.php?error=Transaction failed. Please try again.");
                }
            } else {
                header("location: ../admin/index.php?error=Invalid OTP entered for request ID $request_id.");
            }
        } else {
            header("location: ../admin/index.php?error=Request not found or already processed.");
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>