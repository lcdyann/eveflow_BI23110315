<?php
require_once __DIR__ . '/config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid event ID.");
}

$event_id = intval($_GET['id']);

// Fetch event details with category name
$stmt = $conn->prepare("
    SELECT e.*, c.categoryName 
    FROM events AS e
    LEFT JOIN event_category AS c ON e.category_id = c.category_id
    WHERE e.event_id = ?
");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Event not found.");
}

$event = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Details</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>Event Details</h1>
    </div>
</header>
<body>
    <div class="admin-container">
    <!-- ======= Top Navigation ======= -->
    <?php include ROOT_PATH . '/include/topNav.php'; ?>  

    <main class="main-content" id="main-content">
        <section>
            <h1><?= htmlspecialchars($event['event_name']) ?></h1>
            <p><strong>Category:</strong> <?= htmlspecialchars($event['categoryName'] ?? 'N/A') ?></p>
            <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer']) ?></p>
            <p><strong>Contact:</strong>
                <?= htmlspecialchars($event['contact_person']) ?> /
                <?= htmlspecialchars($event['contact_no']) ?>
            </p>
            <p><strong>Date:</strong> <?= $event['event_date'] ?></p>
            <p><strong>Time:</strong> <?= $event['event_time'] ?></p>
            <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
            <p><strong>Mode:</strong> <?= htmlspecialchars($event['mode']) ?></p>
            <p><strong>Fee:</strong> <?= number_format($event['fee'], 2) ?></p>
            <p><strong>Max Participants:</strong> <?= $event['max_participants'] ?? 'N/A' ?></p>
            <p><strong>Remarks:</strong> <?= htmlspecialchars($event['remarks']) ?></p>

            <?php if (!empty($event['poster_path'])): ?>
                <img
                    src="<?= BASE_PATH_UPLOADS . htmlspecialchars($event['poster_path']) ?>"
                    alt="<?= htmlspecialchars($event['event_name']) ?>"
                    style="max-width:400px;margin-top:15px;"
                >
            <?php endif; ?>

            <div style="margin-top:20px;margin-bottom:20px;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="public/events/register.php?event_id=<?= $row['event_id'] ?>" class="btn btn-green">Register for Event</a>
                <?php else: ?>
                    <a href="/eveflow_BI23110315/auth/register.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" 
                    class="btn btn-green">Sign in / Register to Participate</a>
                <?php endif; ?>
            </div>

            <div style="margin-bottom:20px;margin-top:20px;">
            <a href="index.php" class="btn btn-secondary">Back to Events</a>
            </div>
        </section>
    </main>
</div>

    <!-- ======= Footer ======= -->
  <?php include(ROOT_PATH . '/include/footer.php'); ?> 

    <script>
    // Toggle mobile menu
    const menuIcon = document.getElementById('menu-icon');
    const navLinks = document.getElementById('nav-links');
    menuIcon.onclick = () => navLinks.classList.toggle('active');
  </script>
</body>
</html>
