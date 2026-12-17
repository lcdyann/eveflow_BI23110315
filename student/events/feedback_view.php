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
if (!isset($_GET['event_id']) || !is_numeric($_GET['event_id'])) {
    die("Invalid event ID.");
}

$event_id = (int) $_GET['event_id'];

/* ===== FETCH EVENT INFO ===== */
$sql = "SELECT event_name FROM events WHERE event_id = ? AND created_by = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $event_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Event not found or you do not have permission.");
}
$event = $result->fetch_assoc();
$stmt->close();

/* ===== FETCH FEEDBACK ===== */
$sql = "
    SELECT ef.feedback, ef.rating, ef.created_at, u.name AS participant_name, u.email
    FROM event_feedback ef
    INNER JOIN users u ON ef.user_id = u.user_id
    WHERE ef.event_id = ?
    ORDER BY ef.created_at DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$feedback_result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Feedback - <?= htmlspecialchars($event['event_name']) ?></title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>
<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content"><h1>Feedback for <?= htmlspecialchars($event['event_name']) ?></h1></div>
</header>

<div class="admin-container">
<main class="main-content">
    <?php if ($feedback_result && $feedback_result->num_rows > 0): ?>
    <div style="overflow-x:auto;">
    <table>
        <thead>
            <tr>
                <th>Participant</th>
                <th>Email</th>
                <th>Rating</th>
                <th>Feedback</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $feedback_result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['participant_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['rating']) ?>/5</td>
                <td><?= htmlspecialchars($row['feedback']) ?></td>
                <td><?= $row['created_at'] ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    <?php else: ?>
        <p style="text-align:center;">No feedback submitted yet.</p>
    <?php endif; ?>

    <div style="margin-top:20px;">
        <a href="manage.php" class="btn btn-primary">Back to Manage Events</a>
    </div>
</main>
</div>

<?php include(ROOT_PATH_STUDENT . 'include/footer.php'); ?>
</body>
</html>
