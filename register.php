<?php

session_start();
require_once "db.php";

$errors = array();  
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Get what the user typed
    $name = trim($_POST["name"]);
    $email = strtolower(trim($_POST["email"]));
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    if (strlen($name) < 2) {
        $errors[] = "Please enter your name (at least 2 characters).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }
    if ($password != $confirm) {
        $errors[] = "The two passwords do not match.";
    }

    if (count($errors) == 0) {
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute(array($email));
        if ($stmt->fetch()) {
            $errors[] = "That email is already registered. Please log in instead.";
        }
    }

    if (count($errors) == 0) {
        $hash = password_hash($password, PASSWORD_DEFAULT);   // scramble the password

        $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')");
        $stmt->execute(array($name, $email, $hash));

        $_SESSION["user_id"] = $db->lastInsertId();
        $_SESSION["name"] = $name;
        $_SESSION["role"] = "student";
        header("Location: events.php");
        exit;
    }
}

$page_title = "Register";
include "header.php";
?>

<section class="page-section">
    <p class="tagline">JOIN CAMPUSCONNECT</p>
    <h1>Create Your Account</h1>
    <p class="section-description">Register to see campus events and keep up with what is happening.</p>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo e($error); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <div class="contact-form-card">
        <form method="post" action="register.php">
            <div class="form-group">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name" value="<?php echo e($name); ?>">
            </div>

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?php echo e($email); ?>">
            </div>

            <div class="form-group">
                <label for="password">Password (at least 8 characters)</label>
                <input type="password" id="password" name="password">
            </div>

            <div class="form-group">
                <label for="confirm">Confirm password</label>
                <input type="password" id="confirm" name="confirm">
            </div>

            <button type="submit" class="button contact-submit">Create Account</button>
            <p class="privacy-note">Already have an account? <a href="login.php">Log in</a></p>
        </form>
    </div>
</section>

<?php include "footer.php"; ?>