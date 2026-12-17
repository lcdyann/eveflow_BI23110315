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

$sql = "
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

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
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
  <!-- Use BASE_PATH_CSS constant -->
  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <!-- ======= Hero Section ======= -->
  <header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">      
      <h1>EveFlow Go - Student Dashboard</h1>
    </div>
  </header>
  
  <div class="admin-container">
    <!-- Include Sidebar -->
    <?php include(ROOT_PATH_STUDENT . 'include/sidebar.php'); ?>
    
    <!-- Main Content -->
    <main class="main-content" id="main-content">
        <h2>Approve Registrations</h2>
        <div class="table-wrapper">
            <?php if ($result && $result->num_rows > 0): ?>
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
            <?php while ($row = $result->fetch_assoc()): ?>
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
                            <button type="submit" class="btn btn-primary">Approve</button>
                        </form>

                        <form method="POST" action="approve.php" style="display:inline-block;">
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
</div>
        <?php else: ?>
            <p style="text-align:center;">No pending registrations.</p>
        <?php endif; ?>
        <div style="margin-top:20px;">
          <a href="manage.php" class="btn btn-primary">Back to Manage Events</a>
        </div>
    </main>
</div>
    </main>
  </div>

    <!-- ======= Footer ======= -->
  <?php include(ROOT_PATH_STUDENT . 'include/footer.php'); ?> 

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
