<?php
require_once __DIR__ . '/../../config.php';

/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

/* ---------- HANDLE FORM SUBMISSION ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role  = $_POST['role'] ?? 'User';
    $category = $_POST['category'] ?? 'Public';
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'All fields are required.';
    } else {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Email already exists.';
        } else {
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO users (category, name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("sssss", $category, $name, $email, $password, $role);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                header("Location: users.php");
                exit;
            } else {
                $error = 'Failed to add user.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add User</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>

<div class="admin-container">
    <?php include(ROOT_PATH_ADMIN . '/include/sidebar.php'); ?>
    <main class="main-container">
        <h2>Add User</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post" class="form">
            <label>Name: <input type="text" name="name" required></label>
            <label>Email: <input type="email" name="email" required></label>
            <label>Password: <input type="text" name="password" required></label>
            <label>Role:
                <select name="role">
                    <option value="Admin">Admin</option>
                    <option value="User" selected>User</option>
                </select>
            </label>
            <label>Category:
                <select name="category">
                    <option value="Staff">Staff</option>
                    <option value="Student">Student</option>
                    <option value="Public" selected>Public</option>
                </select>
            </label>
            <div>
                <button type="submit" class="btn btn-primary">Add User</button>
                <a href="users.php" class="btn btn-primary">Cancel</a>
            </div>
        </form>
    </main>
</div>
<script>
            //Toggle submenu in sidebar visibility
            document.querySelectorAll('.submenu-toggle').forEach(btn => {
                btn.addEventListener('click', () => {
                    btn.nextElementSibling.classList.toggle('show');
                });
            })
         </script>
</body>
</html>
