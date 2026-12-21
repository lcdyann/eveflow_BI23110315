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

/* ===== VALIDATE EVENT ID ===== */
if (!isset($_GET['event_id']) || !is_numeric($_GET['event_id'])) {
    die("Invalid event ID.");
}
$event_id = (int) $_GET['event_id'];

/* ===== FETCH EVENT INFO ===== */
$eventStmt = $conn->prepare("SELECT event_name FROM events WHERE event_id = ? AND created_by = ?");
$eventStmt->bind_param("ii", $event_id, $user_id);
$eventStmt->execute();
$eventResult = $eventStmt->get_result();
if ($eventResult->num_rows === 0) {
    die("Event not found or you don't have permission.");
}
$event = $eventResult->fetch_assoc();
$eventStmt->close();

/* ===== FETCH APPROVED PARTICIPANTS ===== */
$sql = "
    SELECT er.user_id, u.name AS user_name, u.email, u.phone, u.organization,
           COALESCE(er.attendance, 0) AS attendance,
            er.attendance_recorded_at
    FROM event_registrations er
    INNER JOIN users u ON er.user_id = u.user_id
    WHERE er.event_id = ? AND er.status = 'approved'
    ORDER BY u.name ASC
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
<title>EveFlow Go - Attendance for <?= htmlspecialchars($event['event_name']) ?></title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>

<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>EveFlow Go - Student Dashboard</h1>
    </div>
</header>

<div class="admin-container">
<?php include(ROOT_PATH_STUDENT . 'include/sidebar.php'); ?>

<main class="main-content">
<h2>Attendance for: <?= htmlspecialchars($event['event_name']) ?></h2>

<?php if ($result && $result->num_rows > 0): ?>
<form method="POST" action="attendance_action.php">
<input type="hidden" name="event_id" value="<?= $event_id ?>">
<table>
<thead>
<tr>
    <th>Participant</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Organization</th>
    <th>Present</th>
    <th>Attendance Recorded At</th>
</tr>
</thead>
<tbody>
<?php while ($row = $result->fetch_assoc()): 
    $attendance = $row['attendance'] ?? 0;
?>
<tr>
    <td><?= htmlspecialchars($row['user_name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><?= htmlspecialchars($row['organization']) ?></td>
    <td style="text-align:center;">
        <input type="checkbox" name="attendance[<?= $row['user_id'] ?>]" value="1"
        <?= $attendance ? 'checked' : '' ?>>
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

<div style="margin-top:20px;text-align:center;">
    <button type="submit" class="btn btn-green">Save Attendance</button>
    <a href="participant_export.php?event_id=<?= $event_id ?>" class="btn btn-primary">Export CSV</a>
    <a href="manage.php" class="btn btn-secondary">Back to Manage Events</a>
</div>
</form>

<?php else: ?>
<p>No approved participants found.</p>
<div style="margin-top:20px;text-align:center;">
    <a href="manage.php" class="btn btn-secondary">Back to Manage Events</a>
</div>
<?php endif; ?>

</main>
</div>
<?php include(ROOT_PATH_STUDENT . 'include/footer.php'); ?>
<script>
    document.querySelectorAll('.submenu-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        btn.nextElementSibling.classList.toggle('show');
      });
    });
  </script>
</body>
</html>
