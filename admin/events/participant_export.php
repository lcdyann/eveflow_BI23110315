<?php
require_once __DIR__ . '/../../config.php';

/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

$event_id = $_GET['event_id'] ?? 0;

// Fetch approved participants for this event
$sql = "
    SELECT 
        u.name AS participant_name,
        u.email,
        u.phone,
        u.organization,
        er.registered_at,
        er.attendance,
        er.attendance_recorded_at,
        e.event_name
    FROM event_registrations er
    INNER JOIN users u ON er.user_id = u.user_id
    INNER JOIN events e ON er.event_id = e.event_id
    WHERE er.status = 'approved' AND er.event_id = ?
    ORDER BY er.registered_at ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
$conn->close();

// Output CSV headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=participants_event_' . $event_id . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, [
    'Event Name',
    'Participant',
    'Email',
    'Phone',
    'Organization',
    'Registered At',
    'Attendance',
    'Attendance Recorded At'
]);

while ($row = $result->fetch_assoc()) {
  fputcsv($output, [
    $row['event_name'],
    $row['participant_name'],
    $row['email'],
    $row['phone'],
    $row['organization'],
    $row['registered_at'],
    !empty($row['attendance']) ? 'Present' : 'Absent',
    $row['attendance_recorded_at'] ?? 'Not recorded'
]);
}

fclose($output);
exit;
