<?php
session_start();
require_once("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["role"] != "admin") {
    die("Access denied. This page is only for the admin.");
}

$note = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $db->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute(array($_POST["id"]));
    $note = "Message deleted.";
}

$messages = $db->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll();

$page_title = "Messages";
include "header.php";
?>

<section class="page-section">
    <p class="tagline">ADMIN AREA</p>
    <h1>Contact Messages</h1>
    <p class="section-description">Messages sent by visitors through the contact form.</p>

    <?php if ($note != "") { ?>
        <div class="alert alert-success"><?php echo e($note); ?></div>
    <?php } ?>

    <div class="table-wrapper admin-table">
        <table class="hours-table">
            <caption>Messages from the contact form</caption>
            <thead>
                <tr>
                    <th scope="col">From</th>
                    <th scope="col">Topic</th>
                    <th scope="col">Message</th>
                    <th scope="col">Received</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($messages) == 0) { ?>
                    <tr><td colspan="5">No messages yet.</td></tr>
                <?php } ?>

                <?php foreach ($messages as $m) { ?>
                    <tr>
                        <th scope="row"><?php echo e($m["name"]); ?><br><small><?php echo e($m["email"]); ?></small></th>
                        <td><?php echo e($m["topic"]); ?></td>
                        <td class="wrap"><?php echo nl2br(e($m["message"])); ?></td>
                        <td><?php echo e($m["created_at"]); ?></td>
                        <td>
                            <form method="post" action="messages.php" onsubmit="return confirm('Delete this message?');">
                                <input type="hidden" name="id" value="<?php echo $m["id"]; ?>">
                                <button type="submit" class="button button-small button-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include "footer.php"; ?>