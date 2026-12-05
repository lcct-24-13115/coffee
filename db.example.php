<?php
// Copy this file to db.php and fill in your own settings.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli("localhost", "DB_USER", "DB_PASSWORD", "kapeh_anne");
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log("DB connection failed: " . $e->getMessage());
    http_response_code(500);
    die("Database connection failed.");
}
