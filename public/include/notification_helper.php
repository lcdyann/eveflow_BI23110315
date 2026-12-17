<?php
function addNotification($conn, $user_id, $title, $message, $type) {
    $stmt = $conn->prepare(
        "INSERT INTO notifications (user_id, title, message, type)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("isss", $user_id, $title, $message, $type);
    $stmt->execute();
}
