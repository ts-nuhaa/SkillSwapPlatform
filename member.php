<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: signin.php");
    exit;
}
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = (int)$_SESSION["user_id"];

    $stmt = $conn->prepare("INSERT IGNORE INTO Members (user_id) VALUES (?)");
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $stmt = $conn->prepare("UPDATE Users 
                            SET u_role = 'member' 
                            WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    header("Location: main.php");
    exit;
}

$title = "Be a member";
require "header.php";
?>
<div class="card form-card">
    <h2>Share your skills!</h2>
    <p>Become a member to publish your own skills.</p>
    <form method="POST">
        <button>Join as member</button>
        <a href="main.php">Cancel</a>
    </form>
</div>
<?php require "footer.php"; ?>