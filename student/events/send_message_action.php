<?php
require_once __DIR__ . '/../../config.php';
// Guna helper notifikasi yang dikongsi (satu salinan untuk semua peranan)
require_once __DIR__ . '/../../include/notification_helper.php';

/* ---------- ACCESS CONTROL ---------- */
if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'student' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}

$sender_id = $_SESSION['user_id'];
$event_id = intval($_POST['event_id']);
$content = trim($_POST['content']);
$receiver_input = $_POST['receiver_id'] ?? '';

$recipients = [];

// Determine recipients
if ($receiver_input === 'all') {
    // Organizer sending to all participants
    $stmt = $conn->prepare("
        SELECT u.user_id 
        FROM event_registrations er
        JOIN users u ON er.user_id = u.user_id
        WHERE er.event_id = ? AND er.status = 'approved'
    ");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $recipients[] = $row['user_id'];
    }
    $stmt->close();
} else {
    // Single recipient (participant → organizer or organizer → participant)
    $receiver_id = intval($receiver_input);
    $recipients[] = $receiver_id;
}

// If no recipients, redirect with error
if (empty($recipients)) {
    header("Location: ../index.php?msg=error&event_id=" . $event_id);
    exit();
}

// Insert message and add notifications
$stmtInsert = $conn->prepare("
    INSERT INTO messages (sender_id, receiver_id, event_id, content) 
    VALUES (?, ?, ?, ?)
");

foreach ($recipients as $rid) {
    $stmtInsert->bind_param("iiis", $sender_id, $rid, $event_id, $content);
    $stmtInsert->execute();

    addNotification(
        $conn,
        $rid,
        'New Message',
        'You have received a new message regarding an event.',
        'message'
    );
}
$stmtInsert->close();

// Redirect back to index with success
header("Location: ../index.php?msg=success&event_id=" . $event_id);
exit;