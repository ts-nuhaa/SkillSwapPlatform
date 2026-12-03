<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="home.php" class="home">SkillSwap</a>
    </header>

    <nav>
        <a href="about.php">About Us</a>
        <?php if (isset($_SESSION["user_id"])) { ?>
            <a href="signout.php">Sign Out</a>
        <?php } else { ?>
            <a href="signin.php">Sign In</a>
            <a href="register.php">Register</a>
        <?php } ?>
    </nav>
