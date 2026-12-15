<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'unitrack_db');
define('DB_PORT', 3306);

$mysqli = mysqli_init();

if (!$mysqli) {
    error_log('UniTrack: Unable to initialize MySQLi.');
    http_response_code(500);
    die('Database initialization failed. Please contact the system administrator.');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli->real_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
    $mysqli->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('UniTrack database connection error: ' . $exception->getMessage());
    http_response_code(500);
    die('Database connection failed. Please verify the database setup and configuration.');
}
