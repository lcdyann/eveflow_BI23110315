<?php
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

// Fetch approved events with category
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
        e.registration_close_date,
        e.max_participants,
        e.fee,
        e.remarks,
        e.poster_path,
        e.is_approved,
        e.visibility
    FROM event_category AS c
    LEFT JOIN events AS e 
        ON e.category_id = c.category_id AND e.is_approved = 1
    ORDER BY c.categoryName ASC, e.event_date DESC
";

$result = $conn->query($sql);

// CSV headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=event_report.csv');

$output = fopen('php://output', 'w');

// CSV column headers
fputcsv($output, ['Event ID','Event Name','Category','Venue','Date','Time','Mode','Organizer','Contact','Max Participants','Fee','Remarks','Visibility']);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['event_id'],
        $row['event_name'],
        $row['categoryName'] ?? 'Uncategorized',
        $row['venue'],
        $row['event_date'],
        $row['event_time'],
        $row['mode'],
        $row['organizer'],
        $row['contact_person'].' / '.$row['contact_no'],
        $row['max_participants'],
        $row['fee'],
        $row['remarks'],
        $row['visibility']
    ]);
}

fclose($output);
exit;
