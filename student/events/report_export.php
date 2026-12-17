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
$user_id = $_SESSION['user_id'];

// Fetch events created by this staff
$sql = "
    SELECT 
        e.event_id,
        e.event_name,
        e.description,
        e.organizer,
        e.contact_person,
        e.contact_no,
        c.categoryName,
        e.venue,
        e.event_date,
        e.event_time,
        e.mode,
        e.max_participants,
        e.fee,
        e.remarks,
        e.poster_path,
        e.is_approved,
        e.visibility
    FROM events AS e
    LEFT JOIN event_category AS c ON e.category_id = c.category_id
    WHERE e.created_by = ?
    ORDER BY e.event_date DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// CSV headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=staff_event_report.csv');

$output = fopen('php://output', 'w');

// CSV column headers
fputcsv($output, ['ID','Event Name','Category','Venue','Date','Time','Mode','Organizer','Contact','Max Participants','Fee','Remarks','Visibility','Status']);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['event_id'],
        $row['event_name'],
        $row['categoryName'] ?? 'N/A',
        $row['venue'],
        $row['event_date'],
        $row['event_time'],
        $row['mode'],
        $row['organizer'],
        $row['contact_person'].' / '.$row['contact_no'],
        $row['max_participants'],
        $row['fee'],
        $row['remarks'],
        $row['visibility'],
        $row['is_approved'] ? 'Approved' : 'Pending'
    ]);
}

fclose($output);
exit;
