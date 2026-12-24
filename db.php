<?php
// MySQL connection (mysqli). Default Laragon settings: user "root", empty password.
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'sumipavi_attendance';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
    exit('Database connection failed. Start MySQL and import database.sql, then check db.php.');
}
