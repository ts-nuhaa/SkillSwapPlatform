<?php
session_start();
require_once "db.php";
$title = "Register";

$errors = [];
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPass = $_POST["confirmPass"] ?? "";

    if ($name === "") $errors[] = "Please enter your name.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Please enter a valid email.";
    if (strlen($password) < 6) $errors[] = "Your password must be at least 6 characters.";
    if ($password !== $confirmPass) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT user_id FROM Users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = "This email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO Members (full_name) VALUES (?)");
            $stmt->bind_param("s", $name);
            $stmt->execute();
            $member_id = $conn->insert_id;

            $stmt = $conn->prepare("INSERT INTO Users (email, pass, member_id) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $email, $hash, $member_id);
            $stmt->execute();

            header("Location: signin.php?registered=1");
            exit;
        }
    }
}

require "header2.php";
?>
<div class="container">
    <h1 class="home">SkillSwap</h1>

    <?php foreach ($errors as $error) { ?>
        <p class="errors"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>

    <div class="form">
        <ul>
            <form method="POST" action="register.php" class="authForm">
                <li>
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                </li>

                <li>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </li>
                
                <li>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" minlength="6" required>
                </li>

                <li>
                    <label for="confirmPass">Confirm password</label>
                    <input type="password" id="confirmPass" name="confirmPass" minlength="6" required>
                </li>
                <button type="submit">Register</button>
            </form>
        </ul>

        <a href="signin.php" class="signinReg">Already have an account?</a>
    </div>
</div>

<?php require "footer.php"; ?>