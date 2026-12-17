<?php
require_once __DIR__ . '/../../config.php'; //global config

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $event_id               = intval($_POST['event_id']);
    $event_name             = trim($_POST['event_name']);
    $description            = trim($_POST['description']);
    $organizer              = $_POST['organizer'] ?? '';
    $contact_person         = $_POST['contact_person'] ?? '';
    $contact_no             = $_POST['contact_no'] ?? '';
    $category_id            = intval($_POST['category_id']);
    $venue                  = trim($_POST['venue']);
    $event_date             = $_POST['date'];
    $event_time             = $_POST['time'] ?? '';
    $mode                   = trim($_POST['mode']);
    $registration_close_date= $_POST['registration_close_date'] ?? $event_date;
    $max_participants       = !empty($_POST['max_participants']) ? intval($_POST['max_participants']) : null;
    $fee                    = !empty($_POST['fee']) ? floatval($_POST['fee']) : 0.00;
    $remarks                = trim($_POST['remarks']);
    $visibility             = $_POST['visibility'] ?? 'public';

    /* ---------- VERIFY OWNERSHIP ---------- */
$check = $conn->prepare(
    "SELECT poster_path FROM events WHERE event_id = ? AND created_by = ?"
);
$check->bind_param("ii", $event_id, $user_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows === 0) {
    exit('Unauthorized edit attempt');
}

$row = $res->fetch_assoc();
$poster_path = $row['poster_path'];

/* ---------- POSTER UPLOAD ---------- */
if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = ROOT_PATH . '/uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES['poster']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
        $file_name = time() . '_' . basename($_FILES['poster']['name']);
        if (move_uploaded_file($_FILES['poster']['tmp_name'], $upload_dir . $file_name)) {
            $poster_path = $file_name;
        }
    }
}

/* ---------- UPDATE ---------- */
$sql = "
UPDATE events SET
    event_name = ?,
    description = ?,
    organizer = ?,
    contact_person = ?,
    contact_no = ?,
    category_id = ?,
    venue = ?,
    event_date = ?,
    event_time = ?,
    mode = ?,
    registration_close_date = ?,
    max_participants = ?,
    fee = ?,
    remarks = ?,
    poster_path = ?,
    visibility = ?
WHERE event_id = ? AND created_by = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssissssssidsissii",
    $event_name,
    $description,
    $organizer,
    $contact_person,
    $contact_no,
    $category_id,
    $venue,
    $event_date,
    $event_time,
    $mode,
    $registration_close_date,
    $max_participants,
    $fee,
    $remarks,
    $poster_path,
    $visibility,
    $event_id,
    $user_id
);

if ($stmt->execute()) {
    echo "Event updated successfully";
} else {
    echo "Update failed: " . $stmt->error;
}

$stmt->close();
$conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EveFlow Go - Admin Dashboard</title>

  <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">      
      <h1>EveFlow Go - Admin Dashboard</h1>
    </div>
  </header>

  <div class="admin-container">
    <!-- Include Sidebar -->
    <?php include(ROOT_PATH_STAFF . 'include/sidebar.php'); ?>

    <!-- Main Content -->
    <main class="main-content" id="main-content">
      <h2>Update Event</h2>

      <p style="padding: 1rem; background-color: #eef; border-radius: 6px;">
        <?php echo $message; ?>
      </p>

      <a href="manage.php" style="display:inline-block; margin-top:10px;">&larr; Back to Manage Events</a>
    </main>
  </div>

    <!-- ======= Footer ======= -->
  <?php
     include("include/footer.php");
  ?>  


  <script>
    // Toggle submenu
    document.querySelectorAll('.submenu-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        btn.nextElementSibling.classList.toggle('show');
      });
    });
  </script>
</body>
</html>
