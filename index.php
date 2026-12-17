<?php
require_once __DIR__ . '/config.php';

$conditions = ["is_approved = 1"];
$params = [];
$types = "";

// Category filter
if (isset($_GET['cat']) && $_GET['cat'] != '0') {
    $conditions[] = "category_id = ?";
    $params[] = $_GET['cat'];
    $types .= "i";
}

// Organizer filter
if (isset($_GET['organizer']) && $_GET['organizer'] != '') {
    $conditions[] = "organizer LIKE ?";
    $params[] = "%" . $_GET['organizer'] . "%";
    $types .= "s";
}

// Date filter
if (isset($_GET['date']) && $_GET['date'] != '') {
    $conditions[] = "event_date = ?";
    $params[] = $_GET['date'];
    $types .= "s";
}

// Build SQL
$sql = "SELECT * FROM events";
if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY event_date ASC";

// Prepare statement
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EveFlow Go - Where Every Events Flow to You</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <!-- ======= Hero Section ======= -->
  <header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
      <img src="assets/img/logo.jpeg" alt="CEMS Logo" class="logo">
      <h1>EveFlow Go</h1>
      <p>Organize, manage, and participate in campus events effortlessly</p>
    </div>
  </header>

  <!-- ======= Top Navigation ======= -->
  <?php include ROOT_PATH . '/include/topNav.php'; ?>  

  <main>
    <section class="intro">
      <h2>Welcome to EveFlow Go - Where Every Events Flow to You</h2>
      <p>
        Discover new events, manage your plans and stay in the loop with everything happening around you, .
        Register or log in to get started.
      </p>
    </section>
    <section class="listing">
      <h2>Event Listing</h2>
        <div>

          <form method="GET" action="index.php">
            <label>Category:</label>
            <select name="cat">
                <option value="0">All</option>
                <option value="1" <?= (isset($_GET['cat']) && $_GET['cat']==1)?"selected":"" ?>>Workshop</option>
                <option value="2" <?= (isset($_GET['cat']) && $_GET['cat']==2)?"selected":"" ?>>Seminar</option>
                <option value="3" <?= (isset($_GET['cat']) && $_GET['cat']==3)?"selected":"" ?>>Competition</option>
                <option value="4" <?= (isset($_GET['cat']) && $_GET['cat']==4)?"selected":"" ?>>Festival</option>
                <option value="5" <?= (isset($_GET['cat']) && $_GET['cat']==5)?"selected":"" ?>>Sport</option>
                <option value="6" <?= (isset($_GET['cat']) && $_GET['cat']==6)?"selected":"" ?>>Course</option>
            </select>

            <label>Organizer:</label>
            <input type="text" name="organizer" value="<?= htmlspecialchars($_GET['organizer'] ?? '') ?>">

            <label>Date:</label>
            <input type="date" name="date" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">

            <button type="submit">Filter</button>
        </form>

		    <div class="event-grid">
          <?php
          if ($result && $result->num_rows > 0):
              while ($row = $result->fetch_assoc()):
                  $poster = htmlspecialchars($row['poster_path']);
                  $name = htmlspecialchars($row['event_name']);
                  $event_id = $row['event_id'];
                  $date = $row['event_date'];
                  $time = $row['event_time'];
                  $organizer = htmlspecialchars($row['organizer']);
          ?>
              <div class="event-card">
                  <?php if($poster): ?>
                      <img src="<?= BASE_URL . "/uploads/$poster" ?>" alt="<?= $name ?>">
                  <?php else: ?>
                      <div class="no-image">No Image</div>
                  <?php endif; ?>
                  <b><?= $name ?></b>
                  <span><?= $date ?> <?= $time ?></span>
                  <span>Organizer: <?= $organizer ?></span>
                  <a href="event_details.php?id=<?= $event_id ?>" class="btn btn-primary">View Details</a>
              </div>
          <?php
              endwhile;
          else:
          ?>
              <p>No events available.</p>
          <?php endif; ?>
          </div>
		    </div>
        </section>
  </main>

  <!-- ======= Footer ======= -->
  <?php include(ROOT_PATH . '/include/footer.php'); ?> 

  <script>
    // Toggle mobile menu
    const menuIcon = document.getElementById('menu-icon');
    const navLinks = document.getElementById('nav-links');
    menuIcon.onclick = () => navLinks.classList.toggle('active');
  </script>
</body>
</html>
