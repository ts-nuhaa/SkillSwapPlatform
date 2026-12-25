<!-- <?php
session_start();
require_once "db.php";
function e($s) { return htmlspecialchars((string)$s); }

// Members only
$userId = (int)($_SESSION["user_id"] ?? 0);
$stmt = $conn->prepare("SELECT member_id FROM Members WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$member = $stmt->get_result()->fetch_assoc();

if (!$member) {
    header("Location: main.php");
    exit;
}
$memberId = (int)$member["member_id"];

// Editing: load the skill only if it belongs to this member
$id = (int)($_GET["id"] ?? 0);
$skill = ["skill_name" => "", "skill_desc" => "", "category_id" => 0, "contact_link" => "", "show_email" => 0, "skills_avail" => "Available"];
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM Skills WHERE skill_id = ? AND member_id = ?");
    $stmt->bind_param("ii", $id, $memberId);
    $stmt->execute();
    $skill = $stmt->get_result()->fetch_assoc();
    if (!$skill) {
        header("Location: main.php");
        exit;
    }
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["skill_name"] ?? "");
    $desc = trim($_POST["skill_desc"] ?? "");
    $cat = (int)($_POST["category_id"] ?? 0);
    $link = trim($_POST["contact_link"] ?? "");
    $showEmail = isset($_POST["show_email"]) ? 1 : 0;
    $avail = ($_POST["skills_avail"] ?? "") === "Busy" ? "Busy" : "Available";
    $skill = ["skill_name" => $name, "skill_desc" => $desc, "category_id" => $cat, "contact_link" => $link, "show_email" => $showEmail, "skills_avail" => $avail];

    if ($name === "" || $desc === "" || !$cat) {
        $msg = "Please fill in the name, description and category.";
    } elseif ($link !== "" && !preg_match('#^https?://#i', $link)) {
        $msg = "The link must start with http:// or https://";
    } elseif ($id) {
        // ===== TEAMMATE: UPDATE PROCEDURE (pass $id, $memberId and the values above) =====

        // =================================================================================
        $msg = "Update procedure not added yet.";
    } else {
        $stmt = $conn->prepare("INSERT INTO Skills (member_id, category_id, skill_name, skill_desc, contact_link, show_email, skills_avail)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("iisssis", $memberId, $cat, $name, $desc, $link, $showEmail, $avail);
        $stmt->execute();
        header("Location: main.php");
        exit;
    }
}

$categories = $conn->query("SELECT category_id, category_name  
                            FROM Category ORDER BY category_name");

$title = $id ? "Edit skill" : "Add skill";
require "header.php";
?>
<div class="card form-card">
    <h2><?= e($title) ?></h2>
    <p class="busy"><?= e($msg) ?></p>
    <form method="POST">
        <label>Skill name <input type="text" name="skill_name" maxlength="100" required value="<?= e($skill["skill_name"]) ?>"></label>
        <label>Description <textarea name="skill_desc" maxlength="255" required><?= e($skill["skill_desc"]) ?></textarea></label>
        <label>Category
            <select name="category_id" required>
                <option value="">Choose one</option>
                <?php foreach ($categories as $c) { ?>
                    <option value="<?= (int)$c["category_id"] ?>" <?= (int)$skill["category_id"] === (int)$c["category_id"] ? "selected" : "" ?>><?= e($c["category_name"]) ?></option>
                <?php } ?>
            </select>
        </label>
        <label>Contact link <input type="url" name="contact_link" maxlength="255" value="<?= e($skill["contact_link"]) ?>"></label>
        <p><input type="checkbox" name="show_email" <?= $skill["show_email"] ? "checked" : "" ?>> Show my email on the card</p>
        <p>
            <input type="radio" name="skills_avail" value="Available" <?= $skill["skills_avail"] === "Available" ? "checked" : "" ?>> Available
            <input type="radio" name="skills_avail" value="Busy" <?= $skill["skills_avail"] === "Busy" ? "checked" : "" ?>> Busy
        </p>
        <button>Save</button>
        <a href="main.php">Cancel</a>
    </form>
</div>
<?php require "footer.php"; ?> -->