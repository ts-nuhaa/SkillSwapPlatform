<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: signin.php");
    exit;
}
require_once "db.php";
require_once "features.php";
function e($s) { return htmlspecialchars((string)$s); }

//member or not
$stmt = $conn->prepare("SELECT member_id FROM Members WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$memberId = (int)($stmt->get_result()->fetch_assoc()["member_id"] ?? 0);

//delete skill
$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && $memberId) {
    $skillId = (int)($_POST["delete_id"] ?? 0);

    $stmt = $conn->prepare("CALL delete_skill(?,?)");
    $stmt->bind_param("ii", $skillId, $memberId);
    $stmt->execute();

    header("Location: main.php");
    exit;
}

// search filter sort
// search filter sort
$search   = trim($_GET["search"] ?? "");
$category = (int)($_GET["category"] ?? 0);
$avail    = $_GET["avail"] ?? "";
$sort     = $_GET["sort"] ?? "newest";

$skills     = search_skills($conn, $search, $category, $avail, $sort);
$total      = count_skills($conn, $search, $category, $avail);
$categories = list_categories($conn);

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
    <?php if ($memberId) { ?><a href="features.php?add=1" class="btn">+ Add skill</a><?php } ?>
<p><?= e($msg) ?></p>

<div class="cards">
    <?php foreach ($skills as $s) { ?>
        <div class="card">
            <h3><?= e($s["skill_name"]) ?></h3>
            <ul>
                <li><?= e($s["full_name"]) ?></li>
                <li>Category: <?= e($s["category_name"]) ?></li>
                <li>Description: <?= e($s["skill_desc"]) ?></li>
                <li><span class="<?= $s["skills_avail"] === "Available" ? "available" : "busy" ?>"><?= e($s["skills_avail"]) ?></span></li>
                <?php if ($s["show_email"]) { ?>
                    <li>Email: <a href="mailto:<?= e($s["email"]) ?>"><?= e($s["email"]) ?></a></li>
                <?php } ?>
                <?php if (preg_match('#^https?://#i', (string)$s["contact_link"])) { ?>
                    <li><a href="<?= e($s["contact_link"]) ?>" target="_blank" rel="noopener">Contact me</a></li>
                <?php } ?>
            </ul>
            <a href="features.php?edit=<?= (int)$s["skill_id"] ?>">Edit</a>
        </div>
    <?php } ?>
</div>
<?php require "footer.php"; ?>