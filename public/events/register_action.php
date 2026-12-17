<?php
require_once __DIR__ . '/../../config.php';


/* ---------- ACCESS CONTROL ---------- */
if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'public' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}
$user_id = $_SESSION['user_id'];

if (!isset($_POST['event_id'], $_POST['action'])) {
    die("Invalid request.");
}

$event_id = intval($_POST['event_id']);
$action = $_POST['action'];

if ($action === 'register') {
    // Check if already registered
    $check_sql = "SELECT * FROM event_registrations WHERE user_id = ? AND event_id = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ii", $user_id, $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $stmt->close();
        header("Location: browse.php?msg=Already registered");
        exit;
    }
    $stmt->close();

    // Insert registration
    $insert_sql = "INSERT INTO event_registrations (user_id, event_id, status, registered_at) VALUES (?, ?, 'pending', NOW())";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ii", $user_id, $event_id);
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: event_details.php?id=$event_id&msg=Registered successfully");
        exit;
    } else {
        die("Error registering: " . $stmt->error);
    }

} elseif ($action === 'unregister') {
    // Delete registration
    $delete_sql = "DELETE FROM event_registrations WHERE user_id = ? AND event_id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("ii", $user_id, $event_id);
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: browse.php?msg=Unregistered successfully");
        exit;
    } else {
        die("Error unregistering: " . $stmt->error);
    }
} else {
    die("Unknown action.");
}
