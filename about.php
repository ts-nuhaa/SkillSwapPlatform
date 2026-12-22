<?php
$title = "About us";
require "header.php";
require "db.php";

$result = $conn->query("SELECT DevPhoto, DevPos, FirstName, LastName FROM developers");
?>

<h1>About Us</h1>

<ul class="dev-list">
    <?php while ($row = $result->fetch_assoc()) { ?>
        <li class="dev">
            <img src="assets/<?php echo htmlspecialchars($row["DevPhoto"]); ?>" alt="<?php echo htmlspecialchars($row["FirstName"]); ?>" class="dev-photo">
            <h3><?php echo htmlspecialchars($row["DevPos"]); ?></h3>
            <p style="font-size: smaller;"><?php echo htmlspecialchars($row["FirstName"] . " " . $row["LastName"]); ?></p>
        </li>
    <?php } ?>
</ul>

<?php require "footer.php"; ?>