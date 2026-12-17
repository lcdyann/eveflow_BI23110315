<?php
session_start();
/**
 * Global Configuration File for EveFlow
 * ----------------------------------
 * - Defines URLs and filesystem paths
 * - Establishes database connection
 * - Auto-detects protocol and host
 */

// --- URL and Path Settings ---
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' 
             || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

$host = $_SERVER['HTTP_HOST'];

// Adjust this to your project folder (relative to document root)
$projectFolder = '/eveflow_BI23110315/';

// Base URL (for web access - client side)
define('BASE_URL', $protocol . $host . $projectFolder);

// Base Root Path (for file system access - server side)
define('ROOT_PATH', rtrim($_SERVER['DOCUMENT_ROOT'] . $projectFolder, '/'));

// --- Common Subpaths (URL-based) ---
define('BASE_PATH_ASSETS', BASE_URL . '/assets');
define('BASE_PATH_CSS', BASE_PATH_ASSETS . '/css/');
define('BASE_PATH_IMG', BASE_PATH_ASSETS . '/img/');
define('BASE_PATH_UPLOADS', BASE_URL . '/uploads/');
define('BASE_PATH_INCLUDE', BASE_URL . '/include/');
define('BASE_PATH_ADMIN', BASE_URL . '/admin/');
define('BASE_PATH_USERS', BASE_URL . '/users/');

// --- Server Paths (for PHP includes) ---
define('ROOT_PATH_ADMIN', ROOT_PATH . '/admin/');
define('ROOT_PATH_STAFF', ROOT_PATH . '/staff/');
define('ROOT_PATH_STUDENT', ROOT_PATH . '/student/');
define('ROOT_PATH_PUBLIC', ROOT_PATH . '/public/');

// --- Database Connection ---
$databaseHost = 'localhost';
$databaseUsername = 'root';
$databasePassword = '';
$databaseName = 'eveflow_BI23110315';

// Use mysqli with error handling
$conn = new mysqli($databaseHost, $databaseUsername, $databasePassword, $databaseName);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Optional: set UTF-8 encoding
$conn->set_charset("utf8");