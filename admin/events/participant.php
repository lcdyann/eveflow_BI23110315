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
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EveFlow Go - View Participants</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>
    <div class="admin-container">
<?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>

<main class="main-content">
<h2>Participants for Event ID <?= htmlspecialchars($event_id) ?></h2>

<?php if ($result->num_rows > 0): ?>
<table>
    <thead>
        <tr>
            <th>Participant</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Organization</th>
            <th>Registered At</th>
            <th>Attendance</th>
            <th>Attendance Recorded At</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['participant_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['organization']) ?></td>
            <td><?= htmlspecialchars($row['registered_at']) ?></td>
            <td>
                <?= !empty($row['attendance']) ? 'Present' : 'Absent' ?>
            </td>
            <td>
                <?= !empty($row['attendance_recorded_at'])
                    ? htmlspecialchars($row['attendance_recorded_at'])
                    : 'Not recorded' ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<div style="margin-top:20px;">
    <a href="participant_export.php?event_id=<?= $event_id ?>" class="btn btn-green">Export Participants CSV</a>
    <a href="manage.php" class="btn btn-primary">Back to Manage Events</a>
</div>

<?php else: ?>
<p>No approved participants for this event.</p>
<a href="manage.php" class="btn btn-primary">Back to Manage Events</a>
<?php endif; ?>

</main>
</div>

<!-- ======= Footer ======= -->
  <?php include(ROOT_PATH_ADMIN . 'include/footer.php'); ?>

  <script>
    // Toggle submenu in sidebar visibility
    document.querySelectorAll('.submenu-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        btn.nextElementSibling.classList.toggle('show');
      });
    });
  </script>

</body>
</html>
