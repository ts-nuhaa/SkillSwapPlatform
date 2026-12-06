<?php
session_start();
$title = "Register";

$errors = [];
$name = "";
$email = "";

//registration logics
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //POST is to get input and "post" to database
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPass = $_POST["confirmPass"] ?? "";

    if ($name === "") {
        $errors[] = "Please enter your name.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    }

    if (strlen($password) < 6) {
        $errors[] = "Your password must be at least 6 characters.";
    }

    if ($password !== $confirmPass) {
        $errors[] = "Password do not match.";
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        header("Location: signin.php?registered=1");
        exit;
    }
}

//html starts here

require "db.php";
require "header2.php";
?>
<div class="container">
    <h1 class="home">SkillSwap</h1>

    <?php if (!empty($errors)) { ?>
        <ul class="errors">
            <?php foreach ($errors as $error) { ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php } ?>
        </ul>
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