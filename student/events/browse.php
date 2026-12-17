<?php
require_once __DIR__ . '/../../config.php';

// Session check for public
if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'student' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}

$user_id = $_SESSION['user_id'];

// Base conditions
$conditions = ["e.is_approved = 1", "e.created_by != ?"];
$params = [$user_id];
$types = "i";

// Filters
if (isset($_GET['cat']) && $_GET['cat'] != '0') {
    $conditions[] = "e.category_id = ?";
    $params[] = (int)$_GET['cat'];
    $types .= "i";
}

if (!empty($_GET['organizer'])) {
    $conditions[] = "e.organizer LIKE ?";
    $params[] = "%" . $_GET['organizer'] . "%";
    $types .= "s";
}

if (!empty($_GET['date'])) {
    $conditions[] = "e.event_date = ?";
    $params[] = $_GET['date'];
    $types .= "s";
}

// SQL
$sql = "SELECT e.*, c.categoryName
        FROM events e
        LEFT JOIN event_category c ON e.category_id = c.category_id";

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY e.event_date ASC, e.event_time ASC";

$stmt = $conn->prepare($sql);
if ($stmt === false) die($conn->error);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Registered events
$registered_event_ids = [];
$reg_sql = "SELECT event_id FROM event_registrations WHERE user_id = ?";
$reg_stmt = $conn->prepare($reg_sql);
$reg_stmt->bind_param("i", $user_id);
$reg_stmt->execute();
$reg_result = $reg_stmt->get_result();
while ($r = $reg_result->fetch_assoc()) $registered_event_ids[] = $r['event_id'];
$reg_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EveFlow Go - Browse Events</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* =========================
   Event Grid & Cards
========================= */
.event-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    padding: 20px 0;
}

.event-card {
    display: flex;
    flex-direction: column;
    align-items: center;   
    text-align: center;    
    background: #fff;                  
    border-radius: 12px;                
    box-shadow: 0 4px 12px rgba(0,0,0,0.1); 
    padding: 15px;                      
    transition: transform 0.2s, box-shadow 0.2s; 
}

.event-card:hover {
    transform: translateY(-5px);        
    box-shadow: 0 8px 20px rgba(0,0,0,0.15); 
    background-color: #f0f4ff;         
}

.event-card img {
    width: 90%;          
    max-width: 300px;    
    height: 200px;        
    object-fit: cover;    
    border-radius: 12px 12px 0 0; 
    margin-bottom: 10px;
}

.event-card b {
    font-size: 1rem;
    margin: 10px;
}

.event-card span {
    display: block;
    margin: 0 10px 10px;
    font-size: 0.9rem;
    color: #555;
}

.event-card .btn {
    margin: 0 10px 10px;
}

.event-card .btn-registered {
    background: #6c757d;
    cursor: default;
}
</style>
</head>
<body>

<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>EveFlow Go - Public Dashboard</h1>
    </div>
</header>

<div class="admin-container">
<?php include(ROOT_PATH_STUDENT . 'include/sidebar.php'); ?>
<main class="main-content">
<section class="listing">
<h2>Available Events</h2>

<form method="GET" action="browse.php">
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
        $is_registered = in_array($event_id, $registered_event_ids);
?>
<div class="event-card">
    <?php if($poster): ?>
        <img src="<?= BASE_PATH_UPLOADS . $poster ?>" alt="<?= $name ?>">
    <?php else: ?>
        <div style="height:250px; background:#ccc; display:flex; align-items:center; justify-content:center;">No Image</div>
    <?php endif; ?>
    <b><?= $name ?></b>
    <span><?= htmlspecialchars($row['categoryName']) ?> | <?= $row['event_date'] ?> <?= $row['event_time'] ?></span>
    <?php if($is_registered): ?>
        <button class="btn btn-registered" disabled>Registered</button>
    <?php else: ?>
        <a href="event_details.php?id=<?= $event_id ?>" class="btn btn-primary">View Details</a>
    <?php endif; ?>
</div>
<?php
    endwhile;
else:
?>
<p>No events available.</p>
<?php endif; ?>
</div>

</section>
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

<?php $stmt->close(); $conn->close(); ?>
