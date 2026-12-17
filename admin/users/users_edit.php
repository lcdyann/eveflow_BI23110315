<?php
require_once __DIR__ . '/../../config.php';


/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}

/* ---------- ACCESS CONTROL ---------- */
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    exit('Access denied');
}
$user_id = (int)($_GET['id'] ?? 0);
if (!$user_id) exit('Invalid user ID.');

$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
if (!$user) exit('User not found.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? $user['role'];
    $category = $_POST['category'] ?? $user['category'];
    $password = $_POST['password'] ?? $user['password'];

    if (!$name || !$email) {
        $error = 'Name and email are required.';
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=?, role=?, category=? WHERE user_id=?");
        $stmt->bind_param("sssssi", $name, $email, $password, $role, $category, $user_id);
        $stmt->execute();
        header("Location: users.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="<?= BASE_PATH_CSS ?>admin.css">
</head>
<body>
<?php include(ROOT_PATH_ADMIN . 'include/sidebar.php'); ?>
<main class="main-content">
    <h2>Edit User</h2>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post" class="form-card">
        <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required></label>
        <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></label>
        <label>Password: <input type="text" name="password" value="<?= htmlspecialchars($user['password']) ?>" required></label>
        <label>Role:
            <select name="role">
                <option value="Admin" <?= $user['role']==='Admin'?'selected':'' ?>>Admin</option>
                <option value="User" <?= $user['role']==='User'?'selected':'' ?>>User</option>
            </select>
        </label>
        <label>Category:
            <select name="category">
                <option value="Staff" <?= $user['category']==='Staff'?'selected':'' ?>>Staff</option>
                <option value="Student" <?= $user['category']==='Student'?'selected':'' ?>>Student</option>
                <option value="Public" <?= $user['category']==='Public'?'selected':'' ?>>Public</option>
            </select>
        </label>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="users.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</main>
</body>
</html>
