<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        exit('Email and password are required.');
    }

    // Fetch user
    $stmt = $conn->prepare("SELECT user_id, name, email, password, role, category FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Plain-text check
        if ($user['password'] === $password) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = strtolower($user['role']);
            $_SESSION['category']= strtolower($user['category']);

            if ($_SESSION['role'] === 'admin'){
                header('Location: ' . BASE_URL . '/admin/index.php');
                exit;
            }

            switch ($_SESSION['category']) {
                case 'staff':
                    header('Location: ' . BASE_URL . '/staff/index.php');
                    exit;
                case 'student':
                    header('Location: ' . BASE_URL . '/student/index.php');
                    exit;
                case 'public':
                    header('Location: ' . BASE_URL . '/public/index.php');
                    exit;
                default:
                    exit('Unknown user role: ' . $_SESSION['role']);
            }
        } else {
            exit('Invalid password.');
        }
    } else {
        exit('User not found.');
    }

} else {
    exit('Invalid request.');
}
