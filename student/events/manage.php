<?php
require_once __DIR__ . '/../../config.php'; //global config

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
        e.event_id,
        e.event_name,
        e.description,
        e.venue,
        e.event_date,
        e.event_time,
        e.mode,
        e.remarks,
        e.poster_path,
        e.organizer,
        e.contact_person,
        e.contact_no,
        e.max_participants,
        e.fee,
        e.is_approved,
        e.visibility,
        c.categoryName
    FROM events AS e
    LEFT JOIN event_category AS c 
        ON e.category_id = c.category_id
    WHERE e.created_by = ?
    ORDER BY e.event_date DESC
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EveFlow Go - Manage Event</title>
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
        <h2>Manage Events</h2>

            <?php if ($result && $result->num_rows > 0): ?>

            <div style="overflow-x:auto;">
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
                    <th>Poster</th>
                    <th>Visibility</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                      <td data-label="ID"><?= $row['event_id'] ?></td>
                      <td data-label="Event Name"><?= htmlspecialchars($row['event_name']) ?></td>
                      <td data-label="Category"><?= htmlspecialchars($row['categoryName'] ?? 'N/A') ?></td>
                      <td data-label="Venue"><?= htmlspecialchars($row['venue']) ?></td>
                      <td data-label="Date"><?= $row['event_date'] ?></td>
                      <td data-label="Time"><?= $row['event_time'] ?></td>
                      <td data-label="Mode"><?= htmlspecialchars($row['mode']) ?></td>
                      <td data-label="Organizer"><?= htmlspecialchars($row['organizer']) ?></td>
                      <td data-label="Contact"><?= htmlspecialchars($row['contact_person'] . ' / ' . $row['contact_no']) ?></td>
                      <td data-label="Max Participants"><?= $row['max_participants'] ?? 'N/A' ?></td>
                      <td data-label="Fee"><?= number_format($row['fee'], 2) ?></td>
                      <td data-label="Remarks"><?= htmlspecialchars($row['remarks']) ?></td>
                      <td data-label="Poster">
                          <?php if (!empty($row['poster_path'])): ?>
                              <img src="<?= BASE_PATH_UPLOADS . htmlspecialchars($row['poster_path']) ?>" alt="Poster">
                          <?php else: ?>
                              N/A
                          <?php endif; ?>
                      </td>
                      <td data-label="Visibility"><?= htmlspecialchars($row['visibility']) ?></td>
                      <td data-label="Status">
                          <?php if ($row['is_approved'] == 1): ?>
                              <span style="color:green;font-weight:bold;">Approved</span>
                          <?php else: ?>
                              <span style="color:red;font-weight:bold;">Pending</span>
                          <?php endif; ?>
                      </td>

                      <td data-label="Actions" style="text-align:center;">
                          <a href="edit.php?id=<?= $row['event_id'] ?>" class="action-btn edit" style="margin-top:10px;">Edit</a>
                          <a href="delete.php?id=<?= $row['event_id'] ?>" class="action-btn delete" style="margin-top:10px";
                            onclick="return confirm('Are you sure to delete this event?')" style="margin-top:10px;">Delete</a>
                          <!-- Participant buttons -->
                          <a href="manage_participant.php?event_id=<?= $row['event_id'] ?>" class="action-btn edit" style="margin-top:10px">Manage Participants</a>
                          <a href="attendance.php?event_id=<?= $row['event_id'] ?>" class="action-btn edit" style="margin-top:10px;">Attendance Participants</a>
                          <!-- Feedback button -->
                          <a href="feedback_view.php?event_id=<?= $row['event_id'] ?>" class="action-btn edit" style="margin-top:10px;">View Feedback</a>
                      </td>
                  </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            </div>
            <?php else: ?>
            <p style="text-align:center;">No events found.</p>
            <?php endif; ?>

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
