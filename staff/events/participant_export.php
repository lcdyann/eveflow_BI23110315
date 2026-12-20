<?php
require_once __DIR__ . '/../../config.php';

if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'staff' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}
$user_id = $_SESSION['user_id'];

// Fetch approved participants
$sql = "
    SELECT 
        e.event_name,
        u.name AS participant_name,
        u.email,
        u.phone,
        u.organization,
        er.registered_at,
        er.attendance,
        er.attendance_recorded_at
    FROM event_registrations er
    INNER JOIN users u ON er.user_id = u.user_id
    INNER JOIN events e ON er.event_id = e.event_id
    WHERE e.created_by = ? AND er.status = 'approved'
    ORDER BY e.event_name, er.registered_at ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
$conn->close();

// Output headers for CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=participants.csv');

$output = fopen('php://output', 'w');

// CSV header
fputcsv($output, [
    'Event Name',
    'Participant Name',
    'Email',
    'Phone',
    'Organization',
    'Registered At',
    'Attendance',
    'Attendance Recorded At'
]);

// CSV rows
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
