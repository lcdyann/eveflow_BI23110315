<?php
require_once __DIR__ . '/../config.php';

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
    $_SESSION['category'] !== 'public' ||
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
        e.event_date,
        e.event_time,
        e.venue,
        e.poster_path,
        e.created_by AS organizer_id
    FROM event_registrations er
    INNER JOIN events e ON er.event_id = e.event_id
    WHERE 
        er.user_id = ?
        AND er.status = 'approved'
        AND e.event_date >= CURDATE()
    ORDER BY e.event_date ASC, e.event_time ASC
";
$stmtEventsList = $conn->prepare($sql);
$stmtEventsList->bind_param("i", $user_id);
$stmtEventsList->execute();
$eventsResult = $stmtEventsList->get_result();
$stmtEventsList->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EveFlow Go - Public Dashboard</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* =========================
   Event Grid & Cards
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
    <?php include(ROOT_PATH_PUBLIC . 'include/sidebar.php'); ?>

    <main class="main-content">
        <h2>Hello, <?= htmlspecialchars($_SESSION['name']) ?></h2>       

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

        <h2>Upcoming Events</h2>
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
                        <form action="<?= BASE_URL ?>/public/events/send_message_action.php" method="post" style="margin-top:5px;">
                            <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                            <input type="hidden" name="receiver_id" value="<?= $event['organizer_id'] ?>">
                            <textarea name="content" placeholder="Message the organizer..." required style="width:100%;margin-top:5px;"></textarea>
                            <button type="submit" class="btn btn-primary" style="margin-top:5px;">Send Message</button>
                        </form>
                        <a href="<?= BASE_URL ?>/public/events/event_details.php?id=<?= $event['event_id'] ?>" class="btn btn-primary">View Details</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No upcoming events.</p>
        <?php endif; ?>

    </main>
</div>

<?php include(ROOT_PATH_PUBLIC . 'include/footer.php'); ?>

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
