<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} 

$pfp = "images/default.png";

if (isset($_SESSION["user_id"])) {
    require_once "db.php";

    $stmt = $conn->prepare("SELECT pic FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $navUser = $stmt->get_result()->fetch_assoc();

    if (!empty($navUser["pic"])) {
        $navPic = $navUser["pic"];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="assets/icon.png">

    <style>
    @import url('https://fonts.googleapis.com/css2?family=Fjalla+One&display=swap');
    </style>
</head>
<body>
    <header>
        <a href="home.php" class="home">SkillSwap</a>
    </header>

    <nav>
        <a href="main.php">Home</a>
        <a href="about.php">About Us</a>
        <?php if (isset($_SESSION["user_id"])) { ?>
            <a href="profile.php"><img src="<?php echo htmlspecialchars($pfp); ?>" alt="Profile Picture" class="nav-profile-pic"></a>
            <a href="signout.php" onclick="return confirm('Are you sure you want to sign out?');">Sign Out</a>
        <?php } else { ?>
            <a href="signin.php">Sign In</a>
            <a href="register.php">Register</a>
            <a href="profile.php"><img src="<?php echo htmlspecialchars($pfp); ?>" alt="Profile Picture" class="nav-profile-pic"></a>
            <a href="signout.php" onclick="return confirm('Are you sure you want to sign out?');">Sign Out</a>
        <?php } ?>
    </nav>
