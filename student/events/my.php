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

// Fetch registered events
$sql = "
    SELECT 
        e.event_id,
        e.event_name,
        e.event_date,
        e.event_time,
        e.venue,
        e.poster_path,
        er.registered_at,
        er.status
    FROM event_registrations er
    INNER JOIN events e ON er.event_id = e.event_id
    WHERE er.user_id = ?
    ORDER BY e.event_date ASC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EveFlow Go - My Registered Events</title>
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
        <h2>My Registered Events</h2>

        <?php if ($result && $result->num_rows === 0): ?>
            <p>No registered events.</p>
        <?php elseif ($result): ?>
        <table border="1" width="100%">
            <thead>
                <tr>
                    <th>Poster</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Venue</th>
                    <th>Registered At</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if (!empty($row['poster_path'])): ?>
                            <img src="<?= BASE_PATH_UPLOADS . htmlspecialchars($row['poster_path']) ?>" style="width:80px;">
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['event_name']) ?></td>
                    <td><?= $row['event_date'] ?></td>
                    <td><?= $row['event_time'] ?></td>
                    <td><?= htmlspecialchars($row['venue']) ?></td>
                    <td><?= $row['registered_at'] ?></td>
                    <td>
                      <?php
                      switch ($row['status']) {
                          case 'pending':
                              echo '<span style="color:orange;font-weight:bold;">Pending</span>';
                              break;
                          case 'approved':
                              echo '<span style="color:green;font-weight:bold;">Approved</span>';
                              break;
                          case 'rejected':
                              echo '<span style="color:red;font-weight:bold;">Rejected</span>';
                              break;
                          default:
                              echo htmlspecialchars($row['status']);
                      }
                      ?>
                      </td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>staff/events/register_action.php" 
                              onsubmit="return confirm('Unregister from this event?');">
                            <input type="hidden" name="event_id" value="<?= $row['event_id'] ?>">
                            <input type="hidden" name="action" value="unregister">
                            <button type="submit" class="btn btn-secondary">Unregister</button>
                            <a href="event_details.php?id=<?= $row['event_id'] ?>" class="btn btn-primary">View</a>
                            <a href="feedback.php?event_id=<?= $row['event_id'] ?>" class="btn btn-primary">Give Feedback</a>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>Error fetching events.</p>
        <?php endif; ?>
    </main>
  </div>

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
