<?php
session_start();
error_reporting(0); // Suppress PHP errors for a cleaner UI in production
include('../includes/db.php'); // Database connection

// Redirect to login if admin is not logged in
if (strlen($_SESSION['rtbsaid'] == 0)) {
    header('location:logout.php');
    exit(); // Always exit after a header redirect
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RTBS Admin | Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body>
    <div class="admin-wrapper">
        <?php include_once('sidebar.php'); ?>

        <div class="admin-main-content">
            <div class="admin-header">
                <span class="nav-toggle" id="nav-toggle"><i class="fas fa-bars"></i></span>
                <div class="breadcrumbs">
                    <span>Home / Dashboard</span>
                </div>
                <div class="header-right">
                    <span class="version-info">Version 1.0</span>
                    <a href="logout.php" class="logout-icon" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <main class="main-container">