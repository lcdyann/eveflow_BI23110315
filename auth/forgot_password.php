<?php
require_once __DIR__ . '/../../config.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $msg = "Please enter your email address.";
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT user_id, name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $user_id = $user['user_id'];

            // Generate a secure token
            $token = bin2hex(random_bytes(32));
            $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

            // Store token in DB
            $stmt = $conn->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE token=?, expires_at=?");
            $stmt->bind_param("issss", $user_id, $token, $expires, $token, $expires);
            $stmt->execute();
            $stmt->close();

            // Send reset email
            $resetLink = BASE_URL . "/auth/reset_password.php?token=" . $token;
            $subject = "Password Reset Request";
            $message = "Hi " . htmlspecialchars($user['name']) . ",\n\n";
            $message .= "Click the link below to reset your password:\n$resetLink\n\n";
            $message .= "This link will expire in 1 hour.\n";
            
            // Note: Use your mail function / SMTP configuration here
            mail($email, $subject, $message);

            $msg = "A password reset link has been sent to your email.";
        } else {
            $msg = "No account found with that email address.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>
<link rel="stylesheet" href="<?= BASE_PATH_CSS ?>auth.css">
</head>
<body>
<div class="auth-container">
    <h2>Forgot Password</h2>
    <?php if ($msg): ?>
        <p class="msg"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <label>Email Address:</label>
        <input type="email" name="email" required placeholder="Enter your email">
        <button type="submit">Send Reset Link</button>
    </form>
    <p><a href="login.php">Back to Login</a></p>
</div>
</body>
</html>
