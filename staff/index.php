<?php
require_once __DIR__ . '/../config.php';

/* ---------- DAILY REMINDER ---------- */
$last_run_file = __DIR__ . '/events/last_reminder.txt';
$today = date('Y-m-d');

if (!file_exists($last_run_file) || file_get_contents($last_run_file) != $today) {
    include __DIR__ . '/events/reminder.php'; // generate notifications
    file_put_contents($last_run_file, $today);
}

/* ---------- FETCH INCOMING MESSAGES ---------- */
$user_id = $_SESSION['user_id'];

$stmtMessages = $conn->prepare("
    SELECT m.message_id, u.name AS sender_name, e.event_name, m.content, m.sent_at
    FROM messages m
    JOIN users u ON m.sender_id = u.user_id
    JOIN events e ON m.event_id = e.event_id
    WHERE m.receiver_id = ?
    ORDER BY m.sent_at DESC
");
$stmtMessages->bind_param("i", $user_id);
$stmtMessages->execute();
$messagesResult = $stmtMessages->get_result();
$stmtMessages->close();

/* ---------- ACCESS CONTROL ---------- */
if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'staff' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}

/* ---------- PERSONAL STATS ---------- */
$staff_id = $_SESSION['user_id'];

// Total events created by this staff
$sqlEvents = "SELECT COUNT(*) AS total_events FROM events WHERE created_by = ?";
$stmtEvents = $conn->prepare($sqlEvents);
$stmtEvents->bind_param("i", $staff_id);
$stmtEvents->execute();
$totalEvents = $stmtEvents->get_result()->fetch_assoc()['total_events'];
$stmtEvents->close();

// Total participants for this staff's events
$sqlParticipants = "
    SELECT COUNT(*) AS total_participants 
    FROM event_registrations er
    INNER JOIN events e ON er.event_id = e.event_id
    WHERE e.created_by = ? AND er.status = 'approved'
";
$stmtParticipants = $conn->prepare($sqlParticipants);
$stmtParticipants->bind_param("i", $staff_id);
$stmtParticipants->execute();
$totalParticipants = $stmtParticipants->get_result()->fetch_assoc()['total_participants'];
$stmtParticipants->close();

/* ---------- MY EVENTS  ---------- */
$sql = "
    SELECT e.event_id, e.event_name, e.event_date, e.event_time, e.venue, e.poster_path, e.created_by AS organizer_id
    FROM events e
    WHERE e.created_by = ? AND e.event_date >= CURDATE()
    ORDER BY e.event_date ASC, e.event_time ASC
";
$stmtEventsList = $conn->prepare($sql);
$stmtEventsList->bind_param("i", $staff_id);
$stmtEventsList->execute();
$eventsResult = $stmtEventsList->get_result();
$stmtEventsList->close();

/* ---------- UPCOMING EVENTS ---------- */
$sqlRegistered = "
    SELECT e.event_id, e.event_name, e.event_date, e.event_time, e.venue, e.poster_path, e.created_by AS organizer_id
    FROM event_registrations er
    JOIN events e ON er.event_id = e.event_id
    WHERE er.user_id = ? AND er.status = 'approved' AND e.event_date >= CURDATE()
    ORDER BY e.event_date ASC, e.event_time ASC
";
$stmtRegistered = $conn->prepare($sqlRegistered);
$stmtRegistered->bind_param("i", $user_id);
$stmtRegistered->execute();
$registeredEvents = $stmtRegistered->get_result();
$stmtRegistered->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EveFlow Go - Staff Dashboard</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    /* =========================
   Event Cards
========================= */
.event-grid, .upcoming-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    padding: 20px 0;
    justify-items: center;
}

.event-card {
    background: #fff;
    padding: 1rem;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: transform 0.2s;
}

.event-card:hover {
    transform: translateY(-5px);
}

.event-card img {
    width: 90%;
    max-width: 280px;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}

.event-card b, .event-card h3 {
    margin: 5px 0;
    font-size: 1rem;
}

.event-card span, .event-card p {
    font-size: 0.9rem;
    color: #555;
    margin: 3px 0;
}

.event-card .btn {
    margin-top: 10px;
    align-self: center;
}

.btn-registered {
    background: #6c757d;
    cursor: default;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
    justify-items: center;
}

.stat-card {
    background: #fff;
    padding: 1rem;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
        <h1>EveFlow Go - Staff Dashboard</h1>
    </div>
</header>

<div class="admin-container">
    <?php include(ROOT_PATH_STAFF . 'include/sidebar.php'); ?>

    <main class="main-content">
        <h2>Hello, <?= htmlspecialchars($_SESSION['name']) ?></h2>       

        <h2>My Event Stats</h2>
            <div class="stats-grid">
                <div class="event-card stat-card">
                    <h3>Total Events Created</h3>
                    <p><?= $totalEvents ?></p>
                </div>

                <div class="event-card stat-card">
                    <h3>Total Participants</h3>
                    <p><?= $totalParticipants ?></p>
                </div>
            </div>

        <h2>Inbox Messages</h2>
        <?php if ($messagesResult && $messagesResult->num_rows > 0): ?>
            <div class="upcoming-grid">
                <?php while ($msg = $messagesResult->fetch_assoc()): ?>
                    <div class="event-card">
                        <p><strong>Event:</strong> <?= htmlspecialchars($msg['event_name']) ?></p>
                        <p><strong>From:</strong> <?= htmlspecialchars($msg['sender_name']) ?></p>
                        <p><?= nl2br(htmlspecialchars($msg['content'])) ?></p>
                        <small><?= $msg['sent_at'] ?></small>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No messages yet.</p>
        <?php endif; ?>

        <h2>My Events Overview</h2>
            <?php if ($eventsResult && $eventsResult->num_rows > 0): ?>
                <div class="upcoming-grid">
                    <?php while ($event = $eventsResult->fetch_assoc()): ?>
                        <?php
                        // Count approved participants
                        $stmtCount = $conn->prepare("SELECT COUNT(*) AS count_participants FROM event_registrations WHERE event_id = ? AND status = 'approved'");
                        $stmtCount->bind_param("i", $event['event_id']);
                        $stmtCount->execute();
                        $countParticipants = $stmtCount->get_result()->fetch_assoc()['count_participants'];
                        $stmtCount->close();
                        ?>
                        <div class="event-card">
                            <?php if (!empty($event['poster_path'])): ?>
                                <img src="<?= BASE_PATH_UPLOADS . htmlspecialchars($event['poster_path']) ?>" alt="<?= htmlspecialchars($event['event_name']) ?>">
                            <?php else: ?>
                                <div style="height:200px; background:#ccc; display:flex; align-items:center; justify-content:center;">No Image</div>
                            <?php endif; ?>
                            <h3><?= htmlspecialchars($event['event_name']) ?></h3>
                            <p><strong>Date:</strong> <?= $event['event_date'] ?></p>
                            <p><strong>Time:</strong> <?= $event['event_time'] ?></p>
                            <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
                            <p><strong>Participants:</strong> <?= $countParticipants ?></p>
                            <?php
                            // Show success message only for this event
                            if (isset($_GET['msg'], $_GET['event_id']) && $_GET['msg'] === 'success' && $_GET['event_id'] == $event['event_id']): ?>
                                <p style="color:green; font-weight:bold; margin-bottom:5px;">Message sent successfully!</p>
                            <?php endif; ?>
                            <!-- Send Message Form -->
                            <form action="<?= BASE_URL ?>/staff/events/send_message_action.php" method="post" style="margin-top:5px;">
                                <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                                <select name="receiver_id" required>
                                    <option value="all">All Participants</option>
                                    <?php
                                    $stmtPart = $conn->prepare("
                                        SELECT u.user_id, u.name 
                                        FROM event_registrations er
                                        JOIN users u ON er.user_id = u.user_id
                                        WHERE er.event_id = ? AND er.status = 'approved'
                                    ");
                                    $stmtPart->bind_param("i", $event['event_id']);
                                    $stmtPart->execute();
                                    $participants = $stmtPart->get_result();
                                    while ($p = $participants->fetch_assoc()):
                                    ?>
                                        <option value="<?= $p['user_id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
                                    <?php endwhile; ?>
                                    <?php $stmtPart->close(); ?>
                                </select>
                                <textarea name="content" placeholder="Type your message..." required style="width:100%;margin-top:5px;"></textarea>
                                <button type="submit" class="btn btn-primary" style="margin-top:5px;">Send Message</button>
                            </form>

                            <a href="<?= BASE_URL ?>/staff/events/event_details.php?id=<?= $event['event_id'] ?>" class="btn btn-primary" style="margin-top:5px;">View Details</a>

                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p>No upcoming events.</p>
            <?php endif; ?>

        <h2>Upcoming Events</h2>
        <?php if ($registeredEvents && $registeredEvents->num_rows > 0): ?>
            <div class="upcoming-grid">
                <?php while ($event = $registeredEvents->fetch_assoc()): ?>
                    <?php
                    // Count approved participants
                    $stmtCount = $conn->prepare("SELECT COUNT(*) AS count_participants FROM event_registrations WHERE event_id = ? AND status = 'approved'");
                    $stmtCount->bind_param("i", $event['event_id']);
                    $stmtCount->execute();
                    $countParticipants = $stmtCount->get_result()->fetch_assoc()['count_participants'];
                    $stmtCount->close();
                    ?>
                    <div class="event-card">
                        <?php if (!empty($event['poster_path'])): ?>
                            <img src="<?= BASE_PATH_UPLOADS . htmlspecialchars($event['poster_path']) ?>" alt="<?= htmlspecialchars($event['event_name']) ?>">
                        <?php else: ?>
                            <div style="height:200px; background:#ccc; display:flex; align-items:center; justify-content:center;">No Image</div>
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($event['event_name']) ?></h3>
                        <p><strong>Date:</strong> <?= $event['event_date'] ?></p>
                        <p><strong>Time:</strong> <?= $event['event_time'] ?></p>
                        <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
                        <form action="<?= BASE_URL ?>/student/events/send_message_action.php" method="post" style="margin-top:5px;">
                        <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                        <input type="hidden" name="receiver_id" value="<?= $event['organizer_id'] ?>">
                        <textarea name="content" placeholder="Message the organizer..." required style="width:100%;margin-top:5px;"></textarea>
                        <button type="submit" class="btn btn-primary" style="margin-top:5px;">Send Message</button>
                    </form>
                        <a href="<?= BASE_URL ?>/staff/events/event_details.php?id=<?= $event['event_id'] ?>" class="btn btn-primary">View Details</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No upcoming events.</p>
        <?php endif; ?>

    </main>
</div>

<?php include(ROOT_PATH_STAFF . 'include/footer.php'); ?>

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
