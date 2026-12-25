<?php
// ============================================================
// features.php
//   INCLUDED  → DB helpers only (safe to require from any page)
//   DIRECT    → serves the Add / Edit skill page
//               features.php?add=1   features.php?edit=ID
// ============================================================

require_once __DIR__ . "/db.php";

// ---------------- DB helpers ----------------
function get_member_id(mysqli $conn, int $userId): int {
    $stmt = $conn->prepare("SELECT member_id FROM Members WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return (int)($row["member_id"] ?? 0);
}

function get_skill(mysqli $conn, int $skillId, int $memberId): ?array {
    $stmt = $conn->prepare("SELECT * FROM Skills WHERE skill_id = ? AND member_id = ?");
    $stmt->bind_param("ii", $skillId, $memberId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
}

function search_skills(mysqli $conn, string $search, int $category, string $avail, string $sort): array {
    $sql = "SELECT s.*, c.category_name, u.full_name, u.email
            FROM Skills s
            JOIN Category c ON c.category_id = s.category_id
            JOIN Members  m ON m.member_id  = s.member_id
            JOIN Users    u ON u.user_id    = m.user_id
            WHERE search_skill(s.skill_name, s.skill_desc, ?)
              AND filter_skill(s.category_id, s.skills_avail, ?, ?)
            ORDER BY sort_skill(?, s.skill_name, s.skill_id)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siss", $search, $category, $avail, $sort);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

function count_skills(mysqli $conn, string $search, int $category, string $avail): int {
    $sql = "SELECT COUNT(*) AS total FROM Skills s
            WHERE search_skill(s.skill_name, s.skill_desc, ?)
              AND filter_skill(s.category_id, s.skills_avail, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $search, $category, $avail);
    $stmt->execute();
    $total = (int)$stmt->get_result()->fetch_assoc()["total"];
    $stmt->close();
    return $total;
}

function add_skill(mysqli $conn, int $memberId, int $cat, string $name,
                   string $desc, string $link, int $showEmail, string $avail): void {
    $stmt = $conn->prepare("CALL add_skill(?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssis", $memberId, $cat, $name, $desc, $link, $showEmail, $avail);
    $stmt->execute();
    $stmt->close();
}

function update_skill(mysqli $conn, int $skillId, int $memberId, int $cat, string $name,
                      string $desc, string $link, int $showEmail, string $avail): void {
    $stmt = $conn->prepare("CALL update_skill(?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisssis", $skillId, $memberId, $cat, $name, $desc, $link, $showEmail, $avail);
    $stmt->execute();
    $stmt->close();
}

function delete_skill(mysqli $conn, int $skillId, int $memberId): void {
    $stmt = $conn->prepare("CALL delete_skill(?, ?)");
    $stmt->bind_param("ii", $skillId, $memberId);
    $stmt->execute();
    $stmt->close();
}

function list_categories(mysqli $conn): array {
    return $conn->query("SELECT category_id, category_name FROM Category ORDER BY category_name")
                ->fetch_all(MYSQLI_ASSOC);
}

// ============================================================
// Direct-access section — runs ONLY when features.php is the page
// ============================================================
if (realpath($_SERVER["SCRIPT_FILENAME"] ?? "") === realpath(__FILE__)) {

    if (session_status() === PHP_SESSION_NONE) session_start();

    function e($s) { return htmlspecialchars((string)$s); }

    if (!isset($_SESSION["user_id"])) { header("Location: signin.php"); exit; }

    $memberId = get_member_id($conn, (int)$_SESSION["user_id"]);
    if (!$memberId) { header("Location: main.php"); exit; }

    $editId = (int)($_GET["edit"] ?? 0);
    $isAdd  = isset($_GET["add"]);
    if (!$editId && !$isAdd) { header("Location: main.php"); exit; }

    $skill = ["skill_name" => "", "skill_desc" => "", "category_id" => 0,
              "contact_link" => "", "show_email" => 0, "skills_avail" => "Available"];

    if ($editId) {
        $row = get_skill($conn, $editId, $memberId);
        if (!$row) { header("Location: main.php"); exit; }
        $skill = $row;
    }

    $msg = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $name   = trim($_POST["skill_name"] ?? "");
        $desc   = trim($_POST["skill_desc"] ?? "");
        $cat    = (int)($_POST["category_id"] ?? 0);
        $link   = trim($_POST["contact_link"] ?? "");
        $showEmail = isset($_POST["show_email"]) ? 1 : 0;
        $avail  = ($_POST["skills_avail"] ?? "") === "Busy" ? "Busy" : "Available";

        $skill = ["skill_name" => $name, "skill_desc" => $desc, "category_id" => $cat,
                  "contact_link" => $link, "show_email" => $showEmail, "skills_avail" => $avail];

        if ($name === "" || $desc === "" || !$cat) {
            $msg = "Please fill in the name, description and category.";
        } elseif ($link !== "" && !preg_match('#^https?://#i', $link)) {
            $msg = "The link must start with http:// or https://";
        } else {
            if ($editId) {
                update_skill($conn, $editId, $memberId, $cat, $name, $desc, $link, $showEmail, $avail);
            } else {
                add_skill($conn, $memberId, $cat, $name, $desc, $link, $showEmail, $avail);
            }
            header("Location: main.php"); exit;
        }
    }

    $categories = list_categories($conn);
    $title = $editId ? "Edit skill" : "Add skill";
    require __DIR__ . "/header.php";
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
    <?php
    require __DIR__ . "/footer.php";
    exit;
}