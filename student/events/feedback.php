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
$sql = "SELECT event_name FROM events WHERE event_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("Event not found.");
}
$event = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Submit Feedback</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>
<header class="hero">
  <div class="overlay"></div>
  <div class="hero-content"><h1>Submit Feedback</h1></div>
</header>

<div class="admin-container">
<main class="main-content">
    <h2><?= htmlspecialchars($event['event_name']) ?></h2>

    <form method="POST" action="feedback_action.php">
        <input type="hidden" name="event_id" value="<?= $event_id ?>">
        <div class="form-group">
            <label for="feedback">Your Feedback:</label>
            <textarea name="feedback" id="feedback" rows="5" required></textarea>
        </div>

        <div class="form-group">
            <label for="rating">Rate this event:</label>
            <select name="rating" id="rating" required>
                <option value="">-- Select Rating --</option>
                <option value="1">1 - Very Poor</option>
                <option value="2">2 - Poor</option>
                <option value="3">3 - Average</option>
                <option value="4">4 - Good</option>
                <option value="5">5 - Excellent</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Submit Feedback</button>
        <a href="my.php" class="btn btn-secondary">Back</a>
    </form>
</main>
</div>

<?php include(ROOT_PATH_STUDENT . 'include/footer.php'); ?>
</body>
</html>
