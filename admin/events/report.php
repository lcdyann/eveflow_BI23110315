<?php
require_once __DIR__ . '/../../config.php'; // global config


/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}
// Fetch categories and their approved events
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
    FROM event_category AS c
    LEFT JOIN events AS e 
        ON e.category_id = c.category_id AND e.is_approved = 1
    ORDER BY c.categoryName ASC, e.event_date DESC
";

$result = $conn->query($sql);

// Group events by category
$eventsByCategory = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $category = $row['categoryName'] ?? 'Uncategorized';
        if (!isset($eventsByCategory[$category])) {
            $eventsByCategory[$category] = [];
        }
        if ($row['event_id']) { // skip categories with no events
            $eventsByCategory[$category][] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CEMS - Event Report by Category</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>EveFlow Go - Event Report by Category</h1>
    </div>
</header>

<div class="admin-container">
<!-- Include Sidebar -->
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>
    <main class="main-content" id="main-content">
        <?php if (!empty($eventsByCategory)): ?>
            <?php foreach ($eventsByCategory as $category => $events): ?>
                <h2><?= htmlspecialchars($category) ?> (<?= count($events) ?> events)</h2>
                <div class="table-wrapper" style="text-align:center;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Event Name</th>
                                <th>Venue</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Mode</th>
                                <th>Organizer</th>
                                <th>Contact</th>
                                <th>Max Participants</th>
                                <th>Fee</th>
                                <th>Poster</th>
                                <th>Remarks</th>
                                <th>Visibility</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($events as $event): ?>
                            <tr>
                                <td><?= $event['event_id'] ?></td>
                                <td><?= htmlspecialchars($event['event_name']) ?></td>
                                <td><?= htmlspecialchars($event['venue']) ?></td>
                                <td><?= $event['event_date'] ?></td>
                                <td><?= $event['event_time'] ?></td>
                                <td><?= htmlspecialchars($event['mode']) ?></td>
                                <td><?= htmlspecialchars($event['organizer']) ?></td>
                                <td><?= htmlspecialchars($event['contact_person'] . ' / ' . $event['contact_no']) ?></td>
                                <td><?= $event['max_participants'] ?? 'N/A' ?></td>
                                <td><?= number_format($event['fee'], 2) ?></td>
                                <td>
                                    <?php if (!empty($event['poster_path'])): ?>
                                        <img src="<?= BASE_PATH_UPLOADS . htmlspecialchars($event['poster_path']) ?>" alt="Poster">
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($event['remarks']) ?></td>
                                <td><?= htmlspecialchars($event['visibility']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="report_export.php" class="btn btn-green" style="margin-top:20px;margin-bottom:30px;">Export Event Report CSV</a>
                </div>
            <?php endforeach; ?>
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
