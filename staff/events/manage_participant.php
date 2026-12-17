<?php
require_once __DIR__ . '/../../config.php';

/* ---------- ACCESS CONTROL ---------- */
if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'staff' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}
$user_id = $_SESSION['user_id'];

/* ===== FETCH PENDING PARTICIPANTS ===== */
$pendingSql = "
    SELECT 
        er.user_id,
        er.event_id,
        er.registered_at,
        er.status,
        u.name AS user_name,
        u.email AS user_email,
        e.event_name
    FROM event_registrations er
    INNER JOIN users u ON er.user_id = u.user_id
    INNER JOIN events e ON er.event_id = e.event_id
    WHERE e.created_by = ? AND er.status = 'pending'
    ORDER BY er.registered_at ASC
";
$pendingStmt = $conn->prepare($pendingSql);
$pendingStmt->bind_param("i", $user_id);
$pendingStmt->execute();
$pendingResult = $pendingStmt->get_result();
$pendingStmt->close();

/* ===== FETCH APPROVED PARTICIPANTS ===== */
$approvedSql = "
    SELECT 
        er.user_id,
        er.event_id,
        er.registered_at,
        er.status,
        u.name AS user_name,
        u.email AS user_email,
        e.event_name
    FROM event_registrations er
    INNER JOIN users u ON er.user_id = u.user_id
    INNER JOIN events e ON er.event_id = e.event_id
    WHERE e.created_by = ? AND er.status = 'approved'
    ORDER BY e.event_name, er.registered_at ASC
";
$approvedStmt = $conn->prepare($approvedSql);
$approvedStmt->bind_param("i", $user_id);
$approvedStmt->execute();
$approvedResult = $approvedStmt->get_result();
$approvedStmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>EveFlow Go - Manage Participants</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>EveFlow Go - Staff Dashboard</h1>
    </div>
</header>

<div class="admin-container">
<?php include(ROOT_PATH_STAFF . 'include/sidebar.php'); ?>

<main class="main-content">
<h2>Pending Registrations</h2>
<div class="table-wrapper">
<?php if ($pendingResult && $pendingResult->num_rows > 0): ?>
<table>
<thead>
<tr>
    <th>Event</th>
    <th>Participant</th>
    <th>Email</th>
    <th>Registered At</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
<?php while ($row = $pendingResult->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['event_name']) ?></td>
    <td><?= htmlspecialchars($row['user_name']) ?></td>
    <td><?= htmlspecialchars($row['user_email']) ?></td>
    <td><?= $row['registered_at'] ?></td>
    <td><span style="color:orange;font-weight:bold;">Pending</span></td>
    <td>
        <form method="POST" action="approve.php" style="display:inline-block;">
            <input type="hidden" name="event_id" value="<?= $row['event_id'] ?>">
            <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
            <input type="hidden" name="action" value="approve">
            <button class="btn btn-green">Approve</button>
        </form>
        <form method="POST" action="approve.php" style="display:inline-block;">
            <input type="hidden" name="event_id" value="<?= $row['event_id'] ?>">
            <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
            <input type="hidden" name="action" value="reject">
            <button class="btn btn-secondary">Reject</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php else: ?>
<p style="text-align:center;">No pending registrations.</p>
<?php endif; ?>
</div>

<h2 style="margin-top:40px;">Approved Participants</h2>
<div class="table-wrapper">
<?php if ($approvedResult && $approvedResult->num_rows > 0): ?>
<table>
<thead>
<tr>
    <th>Event</th>
    <th>Participant</th>
    <th>Email</th>
    <th>Registered At</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
<?php while ($row = $approvedResult->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['event_name']) ?></td>
    <td><?= htmlspecialchars($row['user_name']) ?></td>
    <td><?= htmlspecialchars($row['user_email']) ?></td>
    <td><?= $row['registered_at'] ?></td>
    <td><span style="color:green;font-weight:bold;">Approved</span></td>
    <td>
        <form method="POST" action="participant_action.php" onsubmit="return confirm('Remove participant?');">
            <input type="hidden" name="event_id" value="<?= $row['event_id'] ?>">
            <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
            <input type="hidden" name="action" value="remove">
            <button class="btn btn-secondary">Remove</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php else: ?>
<p style="text-align:center;">No approved participants.</p>
<?php endif; ?>
</div>

<div style="margin-top:20px;">
  <a href="manage.php" class="btn btn-primary">Back to Manage Events</a>
</div>
</main>
</div>

<?php include(ROOT_PATH_STAFF . 'include/footer.php'); ?>
<script>
document.querySelectorAll('.submenu-toggle').forEach(btn => {
  btn.addEventListener('click', () => btn.nextElementSibling.classList.toggle('show'));
});
</script>
</body>
</html>
