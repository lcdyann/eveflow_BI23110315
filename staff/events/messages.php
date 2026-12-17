<?php
require_once __DIR__ . '/../config.php';
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT m.message_id, u.name as sender_name, e.event_name, m.content, m.sent_at
     FROM messages m
     JOIN users u ON m.sender_id = u.user_id
     JOIN events e ON m.event_id = e.event_id
     WHERE m.receiver_id = ?
     ORDER BY m.sent_at DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<h2>Messages from Organizer</h2>
<ul>
<?php while ($m = $result->fetch_assoc()): ?>
    <li>
        <strong>Event:</strong> <?= htmlspecialchars($m['event_name']) ?><br>
        <strong>From:</strong> <?= htmlspecialchars($m['sender_name']) ?><br>
        <p><?= htmlspecialchars($m['content']) ?></p>
        <small><?= $m['sent_at'] ?></small>
    </li>
<?php endwhile; ?>
</ul>
