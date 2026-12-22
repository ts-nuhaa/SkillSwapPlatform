<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: signin.php");
    exit;
}
require_once "db.php";
?>

<?php
$title = "Home";
require "header.php";
?>

<?php require "footer.php"; ?>
