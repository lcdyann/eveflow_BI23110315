<?php
require_once __DIR__ . '/../../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request');
}

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'student') {
    exit('Access denied');
}

$event_id = (int)$_POST['event_id'];
$user_id  = (int)$_POST['user_id'];
$action   = $_POST['action'];

if ($action === 'remove') {
    $stmt = $conn->prepare("
        DELETE FROM event_registrations
        WHERE event_id = ? AND user_id = ?
    ");
    $stmt->bind_param("ii", $event_id, $user_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: manage.php");
exit;
