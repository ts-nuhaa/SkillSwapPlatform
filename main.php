<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: signin.php");
    exit;
}
require_once "db.php";
function e($s) { return htmlspecialchars((string)$s); }

// Is this user a member?
$stmt = $conn->prepare("SELECT member_id FROM Members WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$memberId = (int)($stmt->get_result()->fetch_assoc()["member_id"] ?? 0);

// Delete own skill
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && $memberId) {
    $skillId = (int)($_POST["delete_id"] ?? 0);
    // ===== TEAMMATE: DELETE PROCEDURE (pass $skillId and $memberId) =====

    // ====================================================================
    $msg = "Delete procedure not added yet.";
}

// Search, filter and sort values from the form
$search = trim($_GET["search"] ?? "");
$category = (int)($_GET["category"] ?? 0);
$avail = $_GET["avail"] ?? "";
$sort = $_GET["sort"] ?? "newest";

$sql = "SELECT s.*, c.category_name, u.full_name, u.email
    FROM Skills s
    JOIN Category c ON c.category_id = s.category_id
    JOIN Members m ON m.member_id = s.member_id
    JOIN Users u ON u.user_id = m.user_id";

// ===== TEAMMATE: SQL FUNCTIONS FOR SEARCH, FILTER, SORT =====
// Use $search, $category, $avail, $sort to build on $sql

// ============================================================

$skills = $conn->query($sql);
$categories = $conn->query("SELECT category_id, category_name FROM Category ORDER BY category_name");

$title = "Home";
require "header.php";
?>
<h2>Skills</h2>
<form method="GET" class="toolbar">
    <input type="text" name="search" placeholder="Search skills" value="<?= e($search) ?>">
    <select name="category" onchange="this.form.submit()">
        <option value="0">All categories</option>
        <?php foreach ($categories as $c) { ?>
            <option value="<?= (int)$c["category_id"] ?>" <?= $category === (int)$c["category_id"] ? "selected" : "" ?>><?= e($c["category_name"]) ?></option>
        <?php } ?>
    </select>
    <select name="avail" onchange="this.form.submit()">
        <option value="">Any availability</option>
        <option <?= $avail === "Available" ? "selected" : "" ?>>Available</option>
        <option <?= $avail === "Busy" ? "selected" : "" ?>>Busy</option>
    </select>
    <select name="sort" onchange="this.form.submit()">
        <option value="newest">Newest</option>
        <option value="name" <?= $sort === "name" ? "selected" : "" ?>>Skill name A-Z</option>
    </select>
    <?php if ($memberId) { ?><a href="addSkill.php" class="btn">+ Add skill</a><?php } ?>
</form>
<p><?= e($msg) ?></p>

<div class="cards">
    <?php foreach ($skills as $s) { ?>
        <div class="card">
            <h3><?= e($s["skill_name"]) ?></h3>
            <ul>
                <li>Member: <?= e($s["full_name"]) ?></li>
                <li>Category: <?= e($s["category_name"]) ?></li>
                <li>Description: <?= e($s["skill_desc"]) ?></li>
                <li>Status: <span class="<?= $s["skills_avail"] === "Available" ? "available" : "busy" ?>"><?= e($s["skills_avail"]) ?></span></li>
                <?php if ($s["show_email"]) { ?>
                    <li>Email: <a href="mailto:<?= e($s["email"]) ?>"><?= e($s["email"]) ?></a></li>
                <?php } ?>
                <?php if (preg_match('#^https?://#i', (string)$s["contact_link"])) { ?>
                    <li><a href="<?= e($s["contact_link"]) ?>" target="_blank" rel="noopener">Contact me</a></li>
                <?php } ?>
            </ul>
            <?php if ((int)$s["member_id"] === $memberId) { ?>
                <a href="addSkill.php?id=<?= (int)$s["skill_id"] ?>">Edit</a>
                <form method="POST" onsubmit="return confirm('Delete this skill?');">
                    <button name="delete_id" value="<?= (int)$s["skill_id"] ?>">Delete</button>
                </form>
            <?php } ?>
        </div>
    <?php } ?>
</div>
<?php require "footer.php"; ?>