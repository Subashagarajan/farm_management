<?php
session_start();
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT user_id, username, password, role, full_name FROM users WHERE username = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) == 1) {
                mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $role, $full_name);
                if (mysqli_stmt_fetch($stmt)) {
                    if (password_verify($password, $hashed_password)) {
                        session_regenerate_id();
                        $_SESSION["loggedin"] = true;
                        $_SESSION["user_id"] = $id;
                        $_SESSION["username"] = $username;
                        $_SESSION["role"] = $role;
                        $_SESSION["full_name"] = $full_name;

                        if ($role === 'admin') { header("location: ../admin/index.php"); } 
                        else { header("location: ../farmer/index.php"); }
                    } else { header("location: ../login.php?error=Invalid username or password."); }
                }
            } else { header("location: ../login.php?error=Invalid username or password."); }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($link);
}
?>