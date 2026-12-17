<?php
require_once __DIR__ . '/../../config.php';

/* ---------- ACCESS CONTROL ---------- */
if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'student' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}

$user_id = $_SESSION['user_id'];

/* ===== VALIDATE EVENT ID ===== */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid event ID.");
}

$event_id = (int) $_GET['id'];

/* ===== FETCH EVENT ===== */
$sql = "
    SELECT e.*, c.categoryName
    FROM events e
    LEFT JOIN event_category c ON e.category_id = c.category_id
    WHERE e.event_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Event not found.");
}

$event = $result->fetch_assoc();
$stmt->close();

/* ===== CHECK REGISTRATION STATUS ===== */
$isRegistered = false;

$regSql = "
    SELECT 1 
    FROM event_registrations
    WHERE user_id = ? AND event_id = ?
    LIMIT 1
";

$regStmt = $conn->prepare($regSql);
$regStmt->bind_param("ii", $user_id, $event_id);
$regStmt->execute();
$regStmt->store_result();

$isRegistered = $regStmt->num_rows > 0;
$regStmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EveFlow Go - Manage Event</title>

  <!-- Use BASE_PATH_CSS constant -->
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <!-- ======= Hero Section ======= -->
  <header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">      
      <h1>EveFlow Go - Student Dashboard</h1>
    </div>
  </header>

<div class="admin-container">
    <?php include(ROOT_PATH_STUDENT . 'include/sidebar.php'); ?>

    <main class="main-content">
        <section class="event-details">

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

            <div>
              <?php if ($event['created_by'] == $user_id): ?>
                  <a href="manage.php" class="btn btn-primary">
                      Manage This Event
                  </a>
              <?php elseif ($isRegistered): ?>
                <form action="register_action.php" method="POST" style="display:inline;">
                    <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                    <input type="hidden" name="action" value="unregister">
                    <button type="submit" class="btn btn-secondary"
                        onclick="return confirm('Unregister from this event?');">
                        Unregister
                    </button>
                </form>
            <?php else: ?>
                <form action="register_action.php" method="POST" style="display:inline;"
                    onsubmit="return confirm('Register for this event?');">
                    <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                    <input type="hidden" name="action" value="register">
                    <button type="submit" class="btn btn-green">
                        Register for Event
                    </button>
                </form>
            <?php endif; ?>
    <a href="browse.php" class="btn btn-primary" style="margin-left:10px;">Back to Events</a>
</div>

        </section>
    </main>
</div>

<?php include(ROOT_PATH_STUDENT . 'include/footer.php'); ?>

<script>
    // Toggle submenu in sidebar visibility
    document.querySelectorAll('.submenu-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        btn.nextElementSibling.classList.toggle('show');
      });
    });
  </script>
</body>
</html>
