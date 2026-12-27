<?php
session_start();
$title = "Profile";
require "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

$profile_id = isset($_GET["id"]) ? (int)$_GET["id"] : $_SESSION["user_id"];
$isOwner = ($profileId === (int)$_SESSION["user_id"]);

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->bindec_param("i", $profile_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

require "header.php";
?>

<div class="profile-container">
    <h1>Profile</h1>
    <h2><?php echo htmlspecialchars($user["name"]); ?></h2>
    <p>Email: <?php echo htmlspecialchars($user["email"]); ?></p>

    <?php if ($isOwner) { ?>
        <a href="edit_profile.php">Edit Profile</a>
    <?php } ?>
</div>

<div class="skills-container">
    <h2>Skills</h2>
    
    <?php
    $stmt = $conn->prepare("SELECT skill_name FROM skills WHERE user_id = ?");
    $stmt->bind_param("i", $profile_id);
    $stmt->execute();
    $skills = $stmt->get_result();

    if ($skills->num_rows > 0) {
        echo "<ul>";
        while ($skill = $skills->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($skill["skill_name"]) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>No skills listed.</p>";
    }
    ?>
</div>

<?php require "footer.php"; ?>