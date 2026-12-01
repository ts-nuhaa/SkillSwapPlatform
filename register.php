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

require "header.php";
?>

<h1>Create an account</h1>

<?php if (!empty($errors)) { ?>
    <ul class="errors">
        <?php foreach ($errors as $error) { ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<form method="post" action="register.php" class="authForm">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="6" required>

    <label for="confirmPass">Confirm password</label>
    <input type="password" id="confirmPass" name="confirmPass" minlength="6" required>

    <button type="submit">Register</button>
</form>

<a href="signin.php" class="signinReg">Already have an account?</a>

<?php require "footer.php"; ?>