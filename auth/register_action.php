<?php
 // always at the top
require_once $_SERVER['DOCUMENT_ROOT'] . '/eveflow_BI23110315/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request method.');
}

// --- Get POST data ---
$category = ucfirst(strtolower($_POST['category'] ?? 'public')); // FIX ENUM
$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$organization = trim($_POST['organization'] ?? '');
$password = $_POST['password'] ?? '';
$events = $_POST['event'] ?? [];

if (!$name || !$email || !$phone || !$password || !$organization) {
    $_SESSION['error_msg'] = "Please fill in all required fields.";
    header("Location: /cems_BI23110315/auth/register.php");
    exit;
}

// --- Check if email already exists ---
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    $_SESSION['error_msg'] = "Email already registered.";
    header("Location: /cems_BI23110315/auth/register.php");
    exit;
}
$stmt->close();

// --- Insert user ---
$stmt = $conn->prepare(
    "INSERT INTO users
     (category, name, email, phone, organization, password, role, created_at)
     VALUES (?, ?, ?, ?, ?, ?, 'User', NOW())"
);
$stmt->bind_param("ssssss", $category, $name, $email, $phone, $organization, $password);
$stmt->execute();

if ($stmt->affected_rows <= 0) {
    $stmt->close();
    $_SESSION['error_msg'] = "User insert failed: " . $stmt->error;
    header("Location: /cems_BI23110315/auth/register.php");
    exit;
}

$user_id = $stmt->insert_id;
$stmt->close();

// --- Insert event recommendations ---
if (!empty($events)) {
    $stmt_event = $conn->prepare(
        "INSERT IGNORE INTO user_event_recommend (user_id, categoryName) VALUES (?, ?)"
    );

    foreach ($events as $e) {
        $stmt_event->bind_param("is", $user_id, $e);
        $stmt_event->execute();
    }
    $stmt_event->close();
}
$conn->close();

// --- Success message ---
$_SESSION['success_msg'] = "Registration successful! You can now log in.";
header("Location: /cems_BI23110315/auth/register.php");
exit;
