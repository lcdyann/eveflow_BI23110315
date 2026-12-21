<?php
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit('Access denied');
}

$user_id = $_SESSION['user_id'];

// Fetch notifications
$stmt = $conn->prepare(
    "SELECT notification_id, title, message, type, is_read, created_at
     FROM notifications
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>style.css">
</head>
<body>

<h2>Notifications</h2>

<?php if ($result->num_rows === 0): ?>
    <p>No notifications.</p>
<?php else: ?>
    <ul>
        <?php while ($n = $result->fetch_assoc()): ?>
            <li style="<?= $n['is_read'] ? '' : 'font-weight:bold;' ?>">
                <strong><?= htmlspecialchars($n['title']) ?></strong><br>
                <?= htmlspecialchars($n['message']) ?><br>
                <small><?= $n['created_at'] ?></small>
            </li>
        <?php endwhile; ?>
    </ul>
<?php endif; ?>

</body>
</html>
