<?php
require "db.php";
$stmt = $conn->prepare("UPDATE Users 
                        SET pass = ? 
                        WHERE user_id = ?");

foreach ($conn->query("SELECT user_id, pass FROM Users") as $u) {
    if (password_get_info($u["pass"])["algoName"] !== "unknown") continue; // already hashed
    $hash = password_hash($u["pass"], PASSWORD_DEFAULT);
    $stmt->bind_param("si", $hash, $u["user_id"]);
    $stmt->execute();
}
echo "Done";