<?php
require_once __DIR__ . '/../../config.php'; //global config
// Guna helper notifikasi yang dikongsi (satu salinan untuk semua peranan)
require_once __DIR__ . '/../../include/notification_helper.php';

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

    // FETCH NEW POSTER
    $poster_path = "";

    // --- Handle new poster upload ---
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = ROOT_PATH . '/uploads/'; // absolute path on disk
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["poster"]["name"]);
        $target_file = $upload_dir . $file_name;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed = ["jpg", "jpeg", "png"];
        if (in_array($file_type, $allowed)) {
            if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
                // Save relative path to database (not full server path)
                $poster_path = $file_name;
            }
            else{
              $poster_path = "";
            }
        }
    }

    // --- Insert the record ---
   $stmt = $conn->prepare("
    INSERT INTO events 
    (event_name, description, organizer, contact_person, contact_no, category_id, venue, event_date, event_time, mode, registration_close_date, max_participants, fee, remarks, visibility, poster_path, created_by)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssssiisssssiissi",
    $event_name, $description, $organizer, $contact_person, $contact_no, $category_id, $venue, $event_date, $event_time, $mode, $registration_close_date, $max_participants, $fee, $remarks, $visibility, $poster_path, $user_id
);




    if ($stmt->execute()) {

    $new_event_id = $stmt->insert_id;

    // Notify all users about new event
    $users = $conn->query("SELECT user_id FROM users");

    while ($u = $users->fetch_assoc()) {
        addNotification(
            $conn,
            $u['user_id'],
            'New Event Available',
            'A new event has been published. Check the event list for details.',
            'announcement'
        );
    }

    $message = "✅ Event created successfully.";
} else {
    $message = "❌ Error creating event: " . $stmt->error;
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
  <title>EveFlow Go - Staff Dashboard</title>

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
    <!-- Include Sidebar -->
    <?php include(ROOT_PATH_STAFF . 'include/sidebar.php'); ?>

    <!-- Main Content -->
    <main class="main-content" id="main-content">
      <h2>Update Event</h2>

      <p style="padding: 1rem; background-color: #eef; border-radius: 6px;">
        <?php echo $message; ?>
      </p>

      <a href="manage.php" class="btn btn-primary">&larr; Back to Manage Events</a>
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
