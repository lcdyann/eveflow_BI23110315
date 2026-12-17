<?php
require_once __DIR__ . '/../config.php';

/* ---------- ACCESS CONTROL ---------- */
if (
    !isset($_SESSION['category'], $_SESSION['role']) ||
    $_SESSION['category'] !== 'student' ||
    $_SESSION['role'] !== 'user'
) {
    http_response_code(403);
    exit('Access denied');
}

$user_id = $_SESSION['user_id'];
$msg = '';

/* ---------- UPDATE PROFILE ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $organization = trim($_POST['organization']);
    $password = trim($_POST['password']);

    if (!empty($password)) {
        $stmt = $conn->prepare(
            "UPDATE users 
             SET name = ?, email = ?, phone = ?, organization = ?, password = ?
             WHERE user_id = ?"
        );
        $stmt->bind_param("sssssi", $name, $email, $phone, $organization, $password, $user_id);

    } else {
        $stmt = $conn->prepare(
            "UPDATE users 
             SET name = ?, email = ?, phone = ?, organization = ?
             WHERE user_id = ?"
        );
        $stmt->bind_param("ssssi", $name, $email, $phone, $organization, $user_id);
    }

    if ($stmt->execute()) {
        $msg = "Profile updated successfully.";
    } else {
        $msg = "Profile update failed: " . $stmt->error;
    }

    $stmt->close();
}

/* ---------- FETCH USER DATA ---------- */
$stmt = $conn->prepare(
    "SELECT name, email, phone, organization 
     FROM users 
     WHERE user_id = ?"
);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $phone, $organization);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EveFlow Go - Student Profile</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>EveFlow Go - Student Dashboard</h1>
    </div>
</header>

<div class="admin-container">
    <?php include(ROOT_PATH_STUDENT . 'include/sidebar.php'); ?>

    <main class="section-content">
        <h2>My Profile</h2>

        <?php if ($msg): ?>
            <p style="padding:10px; background:#eef; border-radius:6px;"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <form method="post" style="display:flex; flex-direction:column; gap:1rem; max-width:500px;">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <label>Phone</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($phone) ?>">

            <label>Organization</label>
            <input type="text" name="organization" value="<?= htmlspecialchars($organization) ?>">

            <label>New Password (leave blank to keep current)</label>
            <input type="password" name="password">

            <button type="submit" class="btn btn-primary">Update Profile</button>
        </form>
    </main>
</div>

<?php include(ROOT_PATH_STUDENT . 'include/footer.php'); ?>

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
