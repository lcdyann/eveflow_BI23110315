<?php
require_once __DIR__ . '/../../config.php';

/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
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
    LEFT JOIN event_category AS c 
        ON e.category_id = c.category_id
    WHERE e.is_approved = 0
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
        <h2>Approve Events</h2>
        <div class="table-wrapper">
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
                      <td data-label="ID"><?= $row['event_id'] ?></td>
                      <td data-label="Event Name"><?= htmlspecialchars($row['event_name']) ?></td>
                      <td data-label="Description"><?= htmlspecialchars($row['description']) ?></td>
                      <td data-label="Organizer"><?= htmlspecialchars($row['organizer']) ?></td>
                      <td data-label="Contact Person"><?= htmlspecialchars($row['contact_person']) ?></td>
                      <td data-label="Contact No"><?= htmlspecialchars($row['contact_no']) ?></td>
                      <td data-label="Category"><?= htmlspecialchars($row['categoryName'] ?? 'N/A') ?></td>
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
                              <a href="approve.php?id=<?= $row['event_id'] ?>"style="
                                    background:#28a745;
                                    color:#ffffff;
                                    padding:6px 10px;
                                    border-radius:5px;
                                    text-decoration:none;
                                    font-weight:bold;
                                    display:inline-block;
                                    margin-left:5px;
                                  "
                                  onclick="return confirm('Approve this event?')">
                                  Approve
                                </a>

                          <?php endif; ?>
                      </td>
                  </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="text-align:center;">No events found.</p>
            <?php endif; ?>
        </div>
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
