<?php
require_once __DIR__ . '/../config.php';

/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

/* ---------- FUNCTIONS ---------- */
function getUserStats($conn) {
    $sql = "SELECT role, COUNT(*) AS total FROM users GROUP BY role";
    $result = $conn->query($sql);
    $stats = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $stats[$row['role']] = $row['total'];
        }
    }
    return $stats;
}

function getEventStats($conn) {
    $sql = "SELECT COUNT(*) AS total_events FROM events";
    $result = $conn->query($sql);
    return ($result && $row = $result->fetch_assoc()) ? $row['total_events'] : 0;
}

function getTotalParticipants($conn) {
    $sql = "SELECT COUNT(*) AS total_participants FROM event_registrations";
    $result = $conn->query($sql);
    return ($result && $row = $result->fetch_assoc()) ? $row['total_participants'] : 0;
}

/* ---------- FETCH STATS ---------- */
$userStats = getUserStats($conn);
$totalEvents = getEventStats($conn);
$totalParticipants = getTotalParticipants($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EveFlow Go - Admin Dashboard</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #fff;
    padding: 1rem;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-card h3 {
    margin-bottom: 10px;
    font-size: 1.1rem;
}

.stat-card p {
    font-size: 1rem;
    margin: 5px 0;
}

    </style>
</head>
<body>

<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>EveFlow Go - Admin Dashboard</h1>
    </div>
</header>

<div class="admin-container">
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>

    <main class="main-content" id="main-content">
        <h2>Hello, <?= htmlspecialchars($_SESSION['name']) ?> | Role: <?= htmlspecialchars($_SESSION['role']) ?></></h2>       

        <h2>System Overview</h2>
            <div class="stats-grid">
                <div class="event-card stat-card">
                    <h3>Total Users</h3>
                    <?php foreach ($userStats as $role => $count): ?>
                        <p><?= ucfirst($role) ?>: <?= $count ?></p>
                    <?php endforeach; ?>
                </div>

                <div class="event-card stat-card">
                    <h3>Total Events</h3>
                    <p><?= $totalEvents ?></p>
                </div>

                <div class="event-card stat-card">
                    <h3>Total Participants</h3>
                    <p><?= $totalParticipants ?></p>
                </div>
            </div>
    </main>
</div>

<?php include(ROOT_PATH_ADMIN . 'include/footer.php'); ?>

<script>
    // Toggle submenu in sidebar
    document.querySelectorAll('.submenu-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.nextElementSibling.classList.toggle('show');
        });
    });
</script>

</body>
</html>
