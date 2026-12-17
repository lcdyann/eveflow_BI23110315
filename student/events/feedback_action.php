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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request.");
}

$user_id = $_SESSION['user_id'];
$event_id = (int) ($_POST['event_id'] ?? 0);
$feedback = trim($_POST['feedback'] ?? '');
$rating = (int) ($_POST['rating'] ?? 0);

/* ===== VALIDATE INPUT ===== */
if ($event_id <= 0 || empty($feedback) || $rating < 1 || $rating > 5) {
    die("Invalid input.");
}

/* ===== INSERT FEEDBACK ===== */
$sql = "INSERT INTO event_feedback (event_id, user_id, feedback, rating, created_at) 
        VALUES (?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iisi", $event_id, $user_id, $feedback, $rating);
if ($stmt->execute()) {
    $stmt->close();
    header("Location: my.php?msg=" . urlencode("Feedback submitted successfully."));
    exit;
} else {
    die("Error submitting feedback: " . $conn->error);
}
