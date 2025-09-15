<?php
// config.php - DB connection and common settings
session_start();

$DB_HOST = 'localhost';
$DB_USER = 'root';     // change if needed
$DB_PASS = '';         // change if needed
$DB_NAME = 'student_system';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die("DB Connection failed: " . $mysqli->connect_error);
}

// path to log file
define('LOG_FILE', __DIR__ . '/logs.txt');

function write_log($message) {
    $time = date('Y-m-d H:i:s');
    $line = "[$time] $message" . PHP_EOL;
    // atomic append with file locking
    file_put_contents(LOG_FILE, $line, FILE_APPEND | LOCK_EX);
}

// helper to require login
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// sanitize output for HTML
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
