<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <?php
    // Simple variable for path
    $is_admin = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;  // Check if URL has /admin/
    $path_prefix = $is_admin ? '../' : '';  // If admin, add ../
    ?>
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>assets/css/custom.css">
</head>
<body class="bg-dark text-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-black shadow-lg animate__animated animate__fadeInDown">
        <div class="container">
            <a class="navbar-brand text-orange fw-bold" href="<?php echo $path_prefix; ?>index.php">🎥CineX-Movie Booking System</a>
            <div class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="nav-link text-light hover-orange" href="<?php echo $path_prefix; ?>dashboard.php">Dashboard</a>
                    <a class="nav-link text-light hover-orange" href="<?php echo $path_prefix; ?>logout.php">Logout</a>
                <?php else: ?>
                    <a class="nav-link text-light hover-orange" href="<?php echo $path_prefix; ?>login.php">Login</a>
                    <a class="nav-link text-light hover-orange" href="<?php echo $path_prefix; ?>register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container mt-5 animate__animated animate__fadeInUp">