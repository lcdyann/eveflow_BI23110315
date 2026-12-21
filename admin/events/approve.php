<?php
require_once __DIR__ . '/../../config.php';
// Guna helper notifikasi yang dikongsi (satu salinan untuk semua peranan)
require_once __DIR__ . '/../../include/notification_helper.php';

/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

if (isset($_GET['id'])) {
    $event_id = intval($_GET['id']);

    // 1. Get organizer user_id
    $stmt_org = $conn->prepare(
        "SELECT created_by FROM events WHERE event_id = ?"
    );
    $stmt_org->bind_param("i", $event_id);
    $stmt_org->execute();
    $stmt_org->bind_result($organizer_id);
    $stmt_org->fetch();
    $stmt_org->close();

    // 2. Approve event
    $stmt = $conn->prepare(
        "UPDATE events SET is_approved = 1 WHERE event_id = ?"
    );
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $stmt->close();

    // 3. Notify organizer
    addNotification(
        $conn,
        $organizer_id,
        'Event Approved',
        'Your event has been approved by the admin.',
        'approval'
    );

    header("Location: approve.php");
    exit;
}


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
    FROM events AS e
    LEFT JOIN event_category AS c ON e.category_id = c.category_id
    ORDER BY e.event_date DESC
";

$result = $conn->query($sql);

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
      <h1>EveFlow Go - Admin Dashboard</h1>
    </div>
  </header>
  
  <div class="admin-container">
    <!-- Include Sidebar -->
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>
    
    <!-- Main Content -->
    <main class="main-content" id="main-content">
        <h2>Manage Events</h2>

            <?php if ($result && $result->num_rows > 0): ?>
            <table>
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Event Name</th>
                    <th>Description</th>
                    <th>Organizer</th>
                    <th>Contact Person</th>
                    <th>Contact No</th>
                    <th>Category</th>
                    <th>Venue</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Mode</th>
                    <th>Registration Close Date</th>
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
                      <td data-label="Event Name"><?= htmlspecialchars($row['event_name']) ?></td>
                      <td data-label="Description"><?= htmlspecialchars($row['description']) ?></td>
                      <td data-label="Organizer"><?= htmlspecialchars($row['organizer']) ?></td>
                      <td data-label="Contact Person"><?= htmlspecialchars($row['contact_person']) ?></td>
                      <td data-label="Contact No"><?= htmlspecialchars($row['contact_no']) ?></td>
                      <td data-label="Venue"><?= htmlspecialchars($row['venue']) ?></td>
                      <td data-label="Date"><?= $row['event_date'] ?></td>
                      <td data-label="Time"><?= $row['event_time'] ?></td>
                      <td data-label="Mode"><?= htmlspecialchars($row['mode']) ?></td>
                      <td data-label="Registration Close Date"><?= $row['registration_close_date'] ?></td>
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

                      <td data-label="Actions">
                          <?php if (!$row['is_approved']): ?>
                              <a href="approve.php?id=<?= $row['event_id'] ?>" class="action-btn approve" onclick="return confirm('Approve this event?')">Approve</a>
                          <?php endif; ?>
                      </td>
                  </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="text-align:center;">No events found.</p>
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