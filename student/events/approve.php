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
$staff_id = $_SESSION['user_id'];

/* ---------- HANDLE APPROVE/REJECT ACTION ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = intval($_POST['event_id']);
    $user_id  = intval($_POST['user_id']);
    $action   = $_POST['action']; // 'approve' or 'reject'

    // Verify that the event belongs to this staff
    $stmt = $conn->prepare("SELECT created_by FROM events WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $stmt->bind_result($created_by);
    $stmt->fetch();
    $stmt->close();

    if ($created_by != $staff_id) {
        die("Unauthorized action.");
    }

    // Update registration status
    if (in_array($action, ['approve', 'reject'])) {
        $new_status = $action === 'approve' ? 'approved' : 'rejected';
        $stmt = $conn->prepare("UPDATE event_registrations SET status = ? WHERE event_id = ? AND user_id = ?");
        $stmt->bind_param("sii", $new_status, $event_id, $user_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: pending.php");
    exit;
}

/* ---------- FETCH PENDING REGISTRATIONS ---------- */
$sql = "
    SELECT 
        er.user_id,
        er.event_id,
        er.registered_at,
        u.name AS user_name,
        u.email AS user_email,
        e.event_name
    FROM event_registrations er
    INNER JOIN users u ON er.user_id = u.user_id
    INNER JOIN events e ON er.event_id = e.event_id
    WHERE e.created_by = ? AND er.status = 'pending'
    ORDER BY er.registered_at ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>EveFlow Go - Pending Registrations</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
    <h2>Pending Registrations</h2>

    <?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Participant</th>
                <th>Email</th>
                <th>Registered At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['event_name']) ?></td>
                <td><?= htmlspecialchars($row['user_name']) ?></td>
                <td><?= htmlspecialchars($row['user_email']) ?></td>
                <td><?= $row['registered_at'] ?></td>
                <td>
                    <form method="POST" style="display:inline-block;">
                        <input type="hidden" name="event_id" value="<?= $row['event_id'] ?>">
                        <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                        <input type="hidden" name="action" value="approve">
                        <button type="submit" class="btn btn-primary">Approve</button>
                    </form>

                    <form method="POST" style="display:inline-block;">
                        <input type="hidden" name="event_id" value="<?= $row['event_id'] ?>">
                        <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                        <input type="hidden" name="action" value="reject">
                        <button type="submit" class="btn btn-secondary">Reject</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center;">No pending registrations.</p>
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
