<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: contact.html");
    exit;
}

$name = trim($_POST["studentName"]);
$email = trim($_POST["studentEmail"]);
$topic = trim($_POST["supportTopic"]);
$message = trim($_POST["supportRequest"]);

$errors = array();
if (strlen($name) < 2) {
    $errors[] = "Please enter your name (at least 2 characters).";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if ($topic == "") {
    $errors[] = "Please choose a support topic.";
}
if (strlen($message) < 10 || strlen($message) > 1000) {
    $errors[] = "Your request must be between 10 and 1000 characters.";
}

if (count($errors) == 0) {
    $stmt = $db->prepare("INSERT INTO messages (name, email, topic, message) VALUES (?, ?, ?, ?)");
    $stmt->execute(array($name, $email, $topic, $message));
}

$page_title = "Contact";
include "header.php";
?>
<section class="page-section">
    <?php if (count($errors) == 0) { ?>
        <p class="tagline">MESSAGE RECEIVED</p>
        <h1>Thank you, <?php echo e($name); ?>!</h1>
        <p class="section-description">Your message has been saved. Our support team will reply to <?php echo e($email); ?>.</p>
        <a href="index.html" class="button">Back to Home</a>
    <?php } else { ?>
        <p class="tagline">PLEASE CHECK YOUR MESSAGE</p>
        <h1>We Could Not Send Your Message</h1>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo e($error); ?></li>
                <?php } ?>
            </ul>
        </div>
        <a href="contact.html" class="button">Go Back to the Form</a>
    <?php } ?>
</section>

<?php include "footer.php"; ?>