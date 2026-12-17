<?php
require_once __DIR__ . '/../../config.php';

/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

/* ---------- HANDLE PROMOTION ---------- */
/*
RULE:
- Only Staff can be promoted
- Promotion changes ROLE, not CATEGORY
*/
if (isset($_GET['promote_id'])) {
    $user_id = (int) $_GET['promote_id'];

    $stmt = $conn->prepare(
        "UPDATE users 
         SET role = 'Admin' 
         WHERE user_id = ? AND category = 'Staff'"
    );
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    header("Location: users.php");
    exit;
}

/* ---------- FETCH USERS ---------- */
$users = $conn->query("
    SELECT user_id, name, email, category, role, created_at
    FROM users
    ORDER BY created_at DESC
");

/* ---------- REPORTS (BY ROLE) ---------- */
$report = $conn->query("
    SELECT role, COUNT(*) AS total
    FROM users
    GROUP BY role
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CEMS – Manage Users</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>

<header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
        <h1>CEMS – Admin Dashboard</h1>
    </div>
</header>

<div class="admin-container">
    <?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>

    <main class="main-content">
        <h2>User Management</h2>

        <!-- REPORT -->
        <h3>System Report (by Role)</h3>
        <table>
            <tr>
                <th>Role</th>
                <th>Total Users</th>
            </tr>
            <?php while ($r = $report->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($r['role']) ?></td>
                    <td><?= $r['total'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <br>

        <!-- USERS TABLE -->
        <h3>All Users</h3>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Category</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($u = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= $u['user_id'] ?></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= $u['category'] ?></td>
                    <td><?= $u['role'] ?></td>
                    <td><?= $u['created_at'] ?></td>
                    <td>
                        <?php if ($u['category'] === 'Staff' && $u['role'] !== 'Admin'): ?>
                            <a
                                href="users.php?promote_id=<?= $u['user_id'] ?>"
                                class="action-btn approve"
                                onclick="return confirm('Promote this staff to Admin?')">
                                Promote to Admin
                            </a>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

    </main>
</div>

<script>
document.querySelectorAll('.submenu-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
        btn.nextElementSibling.classList.toggle('show');
    });
});
</script>
</body>
</html>
