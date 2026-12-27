<?php
session_start();
$title = "Sign In";
require "db.php";

$errors = [];
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email)) {
        $errors[] = "Please enter your email address.";
    } 
    
    if (empty($password)) {
        $errors[] = "Please enter your password.";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT user_id, full_name, pass, u_role 
                                FROM Users 
                                WHERE email = ?");
                                
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user["pass"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["user_name"] = $user["full_name"];

            header("Location: main.php");
            exit();
        } else {
            $errors[] = "Incorrect email or password.";
        }
    }
}

require "header2.php";
?>

<div class="container">
    <h1 class="home">SkillSwap</h1>
        
        <?php if (isset($_GET['registered'])) { ?>
            <p class="success-msg">Account created. Please sign in.</p>
        <?php } ?>

        <?php if (!empty($errors)) { ?>
            <ul class="error-msg">
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php } ?>
            </ul>
        <?php } ?>
    <div class="form">
        <h2>Sign in</h2>
        <ul>
            <form method="POST" action="signin.php" class="authForm">
                <li>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                </li>
                <li>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </li>
                <button type="submit">Sign In</button>
            </form>
        </ul>

        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
</div>

<?php require "footer.php"; ?>