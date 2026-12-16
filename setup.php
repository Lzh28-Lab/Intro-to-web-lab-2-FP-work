<?php
session_start();
require_once "db.php";
require_once "config.php";

$messages = array();

$stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute(array($admin_email));

if ($stmt->fetch()) {
    $messages[] = "The admin account already exists.";
} else {
    $hash = password_hash($admin_password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
    $stmt->execute(array($admin_name, $admin_email, $hash));
    $messages[] = "Admin account created. Log in with the email and password from config.php.";
}

$count = $db->query("SELECT COUNT(*) FROM events")->fetchColumn();

if ($count == 0) {
    $sql = "INSERT INTO events (title, description, event_date, venue) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute(array("University Sports Day", "Join exciting sports activities and enjoy some friendly competition.", date("Y-m-d", strtotime("+14 days")), "University Sports Complex"));
    $stmt->execute(array("Career Fair", "Meet potential employers and learn more about future career opportunities.", date("Y-m-d", strtotime("+21 days")), "Main Hall, Student Centre"));
    $stmt->execute(array("Cultural Night", "Celebrate diversity of cultures with performances and activities from around the world.", date("Y-m-d", strtotime("+35 days")), "University Auditorium"));
    $messages[] = "Added 3 sample events.";
} else {
    $messages[] = "Events already exist, so no sample events were added.";
}

$page_title = "Setup";
include "header.php";
?>

<section class="page-section">
    <p class="tagline">ONE-TIME SETUP</p>
    <h1>Setup Finished</h1>

    <div class="contact-form-card">
        <ul class="setup-list">
            <?php foreach ($messages as $message) { ?>
                <li><?php echo e($message); ?></li>
            <?php } ?>
        </ul>
        <p style="margin-top:20px"><a href="login.php" class="button">Go to Login</a></p>
    </div>
</section>

<?php include "footer.php"; ?>