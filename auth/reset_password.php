<?php
require_once __DIR__ . '/../../config.php';

$msg = '';
$showForm = false;

// Get token from URL
$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Invalid password reset link.");
}

// Check if token exists and not expired
$stmt = $conn->prepare("SELECT pr.user_id, u.email FROM password_resets pr INNER JOIN users u ON pr.user_id = u.user_id WHERE pr.token = ? AND pr.expires_at > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Invalid or expired token.");
}

$user = $result->fetch_assoc();
$user_id = $user['user_id'];
$email = $user['email'];
$showForm = true;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = trim($_POST['password'] ?? '');
    $confirm = trim($_POST['confirm_password'] ?? '');

    if (empty($password) || empty($confirm)) {
        $msg = "All fields are required.";
    } elseif ($password !== $confirm) {
        $msg = "Passwords do not match.";
    } else {

        // Store password
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        $stmt->bind_param("si", $password, $user_id);
        $stmt->execute();
        $stmt->close();


        // Delete token
        $stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();

        $msg = "Password successfully reset. You can now <a href='login.php'>login</a>.";
        $showForm = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>auth.css">
</head>
<body>
<div class="auth-container">
    <h2>Reset Password</h2>
    <?php if ($msg): ?>
        <p class="msg"><?= $msg ?></p>
    <?php endif; ?>

    <?php if ($showForm): ?>
    <form method="POST" action="">
        <label>New Password:</label>
        <input type="password" name="password" required placeholder="Enter new password">

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" required placeholder="Confirm new password">

        <button type="submit">Reset Password</button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
