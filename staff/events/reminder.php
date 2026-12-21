<?php
require_once __DIR__ . '/../../config.php';
// Guna helper notifikasi yang dikongsi (satu salinan untuk semua peranan)
require_once __DIR__ . '/../../include/notification_helper.php';

// Number of days before event to send reminder
$daysBefore = 3;
$today = date('Y-m-d');
$reminderDate = date('Y-m-d', strtotime("+$daysBefore days"));

// Get events happening in $daysBefore days
$sql = "SELECT event_id, event_name FROM events WHERE event_date = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $reminderDate);
$stmt->execute();
$events = $stmt->get_result();
$stmt->close();

while ($event = $events->fetch_assoc()) {
    // Get approved participants
    $stmtPart = $conn->prepare("SELECT user_id FROM event_registrations WHERE event_id = ? AND status = 'approved'");
    $stmtPart->bind_param("i", $event['event_id']);
    $stmtPart->execute();
    $participants = $stmtPart->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmtPart->close();

    // Send notification to each participant
    foreach ($participants as $p) {
        addNotification(
            $conn,
            $p['user_id'],
            "Reminder: {$event['event_name']} in $daysBefore days",
            "This is a reminder that the event '{$event['event_name']}' is happening on {$reminderDate}.",
            "reminder"
        );
    }
}
