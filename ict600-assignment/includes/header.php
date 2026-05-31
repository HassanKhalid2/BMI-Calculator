<?php
session_start();

$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

<header>
    <nav>
        <div class="nav-container">
        <a href="index.php" class="nav-title">Hassan BMI Calculator</a>

        <ul>
            <li>
                <a class="nav-link <?php if ($currentPage == 'index.php') {
                    echo 'active';
                    } ?>" href="index.php">My Profile
                </a>
            </li>
            <li>
                <a class="nav-link <?php if ($currentPage == 'form.php') {
                                echo 'active';
                            } ?>" href="form.php">Form</a>
            </li>
        </ul>
        </div>
    </nav>
</header>
