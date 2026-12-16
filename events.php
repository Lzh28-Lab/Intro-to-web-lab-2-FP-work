<?php
session_start();
require_once "db.php";

$is_admin = false;
if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin") {
    $is_admin = true;
}

$errors = array();
$message = "";
$title = "";
$description = "";
$event_date = "";
$venue = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
     if (!$is_admin) {
        die("You are not allowed to do this.");
    }

     if ($_POST["action"] == "add") {
        $title = trim($_POST["title"]);
        $description = trim($_POST["description"]);
        $event_date = trim($_POST["event_date"]);
        $venue = trim($_POST["venue"]);

        if (strlen($title) < 3 || strlen($title) > 100) {
            $errors[] = "Title must be 3 to 100 characters.";
        }
        if (strlen($description) < 10 || strlen($description) > 300) {
            $errors[] = "Description must be 10 to 300 characters.";
        }
        if ($event_date == "" || strtotime($event_date) === false) {
            $errors[] = "Please choose a valid date.";
        }
        if (strlen($venue) < 2 || strlen($venue) > 100) {
            $errors[] = "Venue must be 2 to 100 characters.";
        }

        if (count($errors) == 0) {
            $stmt = $db->prepare("INSERT INTO events (title, description, event_date, venue) VALUES (?, ?, ?, ?)");
            $stmt->execute(array($title, $description, $event_date, $venue));
            $message = "Event added.";
            // clear the form
            $title = "";
            $description = "";
            $event_date = "";
            $venue = "";
        }
    }

     if ($_POST["action"] == "delete") {
        $stmt = $db->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute(array($_POST["id"]));
        $message = "Event deleted.";
    }
}

$events = $db->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll();

$page_title = "Events";
include "header.php";
?>

<section class="events-section">
    <p class="tagline">CAMPUS ACTIVITIES</p>
    <h1 class="page-title">Upcoming Events</h1>
    <p class="section-description">See what is happening on campus.</p>

    <?php if ($message != "") { ?>
        <div class="alert alert-success"><?php echo e($message); ?></div>
    <?php } ?>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $error) { ?>
                    <li><?php echo e($error); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <?php if (count($events) == 0) { ?>
        <p>There are no events yet.</p>
    <?php } ?>

    <div class="event-container">
        <?php foreach ($events as $event) { ?>
            <article class="event-card">
                <div class="event-icon">📅</div>
                <h3><?php echo e($event["title"]); ?></h3>
                <p><?php echo e($event["description"]); ?></p>
                <p class="event-meta">
                    <strong>Date:</strong> <?php echo date("j F Y", strtotime($event["event_date"])); ?><br>
                    <strong>Venue:</strong> <?php echo e($event["venue"]); ?>
                </p>

                <?php if ($is_admin) { ?>
                    <form method="post" action="events.php" onsubmit="return confirm('Delete this event?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $event["id"]; ?>">
                        <button type="submit" class="button button-small button-danger">Delete</button>
                    </form>
                <?php } ?>
            </article>
        <?php } ?>
    </div>

    <?php if ($is_admin) { ?>
        <div class="admin-box">
            <h2>Add a New Event</h2>
            <div class="contact-form-card">
                <form method="post" action="events.php">
                    <input type="hidden" name="action" value="add">

                    <div class="form-group">
                        <label for="title">Event title</label>
                        <input type="text" id="title" name="title" value="<?php echo e($title); ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4"><?php echo e($description); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="event_date">Date</label>
                        <input type="date" id="event_date" name="event_date" value="<?php echo e($event_date); ?>">
                    </div>

                    <div class="form-group">
                        <label for="venue">Venue</label>
                        <input type="text" id="venue" name="venue" value="<?php echo e($venue); ?>">
                    </div>

                    <button type="submit" class="button contact-submit">Add Event</button>
                </form>
            </div>
        </div>
    <?php } ?>
</section>

<?php include "footer.php"; ?>