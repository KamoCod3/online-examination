<?php
// Database configuration template
// Copy this file to config.php and update with your actual database credentials

// For XAMPP (Local Development)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP password is empty
define('DB_NAME', 'online_examination_system');

// For Production Hosting
// Uncomment and update these with your hosting provider's database credentials
// define('DB_HOST', 'localhost'); // or your hosting provider's database host
// define('DB_USER', 'your_database_username');
// define('DB_PASS', 'your_database_password');
// define('DB_NAME', 'your_database_name');

// Create database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Enable CORS for API requests
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Production: Disable error display
// Uncomment these lines when deploying to production
// error_reporting(0);
// ini_set('display_errors', 0);

?>

