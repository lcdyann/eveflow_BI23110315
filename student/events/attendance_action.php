
<?php
require_once __DIR__ . '/../../config.php';

if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'student' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['event_id'])) {
    exit('Invalid request.');
}

$user_id = $_SESSION['user_id'];
$event_id = (int) $_POST['event_id'];
$attendanceData = $_POST['attendance'] ?? [];

/* ===== VERIFY EVENT OWNERSHIP ===== */
$stmt = $conn->prepare("SELECT event_id FROM events WHERE event_id = ? AND created_by = ?");
$stmt->bind_param("ii", $event_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Event not found or permission denied.");
}
$stmt->close();

/* ===== RESET UNTICKED ATTENDANCE ===== */
if (!empty($attendanceData)) {
    $placeholders = implode(',', array_fill(0, count($attendanceData), '?'));
    $types = str_repeat('i', count($attendanceData) + 1);

    $sql = "
        UPDATE event_registrations
        SET attendance = 0,
            attendance_recorded_at = NULL
        WHERE event_id = ?
        AND user_id NOT IN ($placeholders)
    ";

    $stmt = $conn->prepare($sql);
    $params = array_merge([$event_id], array_map('intval', array_keys($attendanceData)));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $stmt->close();
} else {
    $stmt = $conn->prepare("
        UPDATE event_registrations
        SET attendance = 0,
            attendance_recorded_at = NULL
        WHERE event_id = ?
    ");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $stmt->close();
}

/* ===== UPDATE TICKED ATTENDANCE ===== */
if (!empty($attendanceData)) {
    $stmt = $conn->prepare("
        UPDATE event_registrations
        SET attendance = 1,
            attendance_recorded_at = COALESCE(attendance_recorded_at, NOW())
        WHERE event_id = ? AND user_id = ?
    ");

    foreach ($attendanceData as $uid => $val) {
        $uid = (int) $uid;
        $stmt->bind_param("ii", $event_id, $uid);
        $stmt->execute();
    }

    $stmt->close();
}

$conn->close();

header("Location: attendance.php?event_id=$event_id");
exit;
