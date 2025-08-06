<?php
session_start();
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farm Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Farm Management System - <?php echo ucfirst(htmlspecialchars($_SESSION["role"])); ?> Portal</h1>
        <nav>
            Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    <main>