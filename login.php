<?php

session_start();
require_once "db.php";

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST["email"]));
    $password = $_POST["password"];

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute(array($email));
    $user = $stmt->fetch();

     if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];
        header("Location: events.php");
        exit;
    } else {
        $error = "Incorrect email or password.";
    }
}

$page_title = "Login";
include "header.php";
?>

<section class="page-section">
    <p class="tagline">WELCOME BACK</p>
    <h1>Log In</h1>
    <p class="section-description">Log in to see campus events.</p>

    <?php if ($error != "") { ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php } ?>

    <div class="contact-form-card">
        <form method="post" action="login.php">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="<?php echo e($email); ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit" class="button contact-submit">Log In</button>
            <p class="privacy-note">New here? <a href="register.php">Create an account</a></p>
        </form>
    </div>
</section>

<?php include "footer.php"; ?>