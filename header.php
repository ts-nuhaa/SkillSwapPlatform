<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} 

$pfp = "images/default.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css?v=<?php echo filemtime('style.css'); ?>">
    <link rel="icon" href="assets/icon.png">

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap');
    </style>
</head>
<body>
    <header>
        <a href="main.php" class="home">SkillSwap</a>
    </header>

    <nav>
        <a href="main.php">Home</a>
        <a href="about.php">About Us</a>
        <?php if (isset($_SESSION["user_id"])) { ?>
            <a href="signout.php" onclick="return confirm('Are you sure you want to sign out?');">Sign Out</a>
        <?php } else { ?>
            <a href="signin.php">Sign In</a>
            <a href="register.php">Register</a>
        <?php } ?>

        <?php if (isset($_SESSION["user_id"])) {
            require_once "db.php";
            $navStmt = $conn->prepare("SELECT member_id 
                                        FROM Members 
                                        WHERE user_id = ?");
            $navStmt->bind_param("i", $_SESSION["user_id"]);
            $navStmt->execute();
            if ($navStmt->get_result()->num_rows === 0) { ?>
                <a href="member.php" class="join" title="Share your skills!">Be a member</a>
        <?php }
        } ?>
    </nav>
