<?php
require_once __DIR__ . '/../../config.php';

/* ---------- ACCESS CONTROL ---------- */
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Event Report</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>
<div class="admin-container"> 
<?php include(ROOT_PATH_STUDENT . 'include/sidebar.php'); ?>

<main class="main-content">
<h2>My Event Report</h2>

<?php if ($result && $result->num_rows > 0): ?>
    <div style="text-align:center;">
        <a href="report_export.php" class="btn btn-green" style="margin-bottom:15px;">Export CSV</a>
    </div>
    
    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Event Name</th>
                <th>Category</th>
                <th>Venue</th>
                <th>Date</th>
                <th>Time</th>
                <th>Mode</th>
                <th>Organizer</th>
                <th>Contact</th>
                <th>Max Participants</th>
                <th>Fee</th>
                <th>Remarks</th>
                <th>Visibility</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['event_id'] ?></td>
                <td><?= htmlspecialchars($row['event_name']) ?></td>
                <td><?= htmlspecialchars($row['categoryName'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($row['venue']) ?></td>
                <td><?= $row['event_date'] ?></td>
                <td><?= $row['event_time'] ?></td>
                <td><?= htmlspecialchars($row['mode']) ?></td>
                <td><?= htmlspecialchars($row['organizer']) ?></td>
                <td><?= htmlspecialchars($row['contact_person'].' / '.$row['contact_no']) ?></td>
                <td><?= $row['max_participants'] ?? 'N/A' ?></td>
                <td><?= number_format($row['fee'],2) ?></td>
                <td><?= htmlspecialchars($row['remarks']) ?></td>
                <td><?= htmlspecialchars($row['visibility']) ?></td>
                <td>
                    <?= $row['is_approved'] ? '<span style="color:green;">Approved</span>' : '<span style="color:red;">Pending</span>' ?>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
<?php else: ?>
    <p>No events found.</p>
<?php endif; ?>
</main>
</div>
<?php include(ROOT_PATH_STUDENT . 'include/footer.php'); ?>

<script>
document.querySelectorAll('.submenu-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
        btn.nextElementSibling.classList.toggle('show');
    });S
});
</script>
</body>
</html>
