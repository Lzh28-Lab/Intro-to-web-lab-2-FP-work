<?php

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo e($page_title); ?> | CampusConnect</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header class="navbar">
            <a href="index.html" class="logo">CampusConnect</a>

            <nav>
                <a href="index.html">Home</a>
                <a href="services.html">Services</a>
                <a href="events.php" <?php if ($page_title == "Events") {echo 'class="active"';} ?>>Events</a>
                <a href="contact.html">Contact</a>

                <?php if (isset($_SESSION['user_id'])): { ?>
                    <?php if ($_SESSION["role"] == "admin") {?>
                        <a href="messages.php" <?php if ($page_title == "Messages") {echo 'class="active"';} ?>>Messages</a>
                    <?php } ?>
                    <a href="logout.php">Logout (<?php echo e($_SESSION['name']); ?>)</a>
                <?php } else: ?>
                    <a href="login.php" <?php if ($page_title == "Login") { echo 'class="active"';} ?>>Login</a>
                <?php endif; ?>
            </nav>
        </header>

        <main>