<?php
set_exception_handler(static function (Throwable $error): void {
    error_log($error->getMessage());
    http_response_code(500);
    $endpoint = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $jsonEndpoints = ['app_db.php', 'get_appointments.php', 'update_appointments.php', 'delete_appointments.php', 'get_profile.php', 'upload_profile.php', 'get_notifications.php', 'admin-confirm_appointment.php', 'admin_delete_appointment.php', 'admin_logout.php', 'logout.php', 'csrf_token.php', 'auth_status.php'];
    if (in_array($endpoint, $jsonEndpoints, true)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'The request could not be completed. Please try again.']);
    } else {
        header('Content-Type: text/plain; charset=utf-8');
        echo 'The request could not be completed. Please try again.';
    }
    exit;
});

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    getenv('DB_NAME') ?: 'medical_appointment',
    (int)(getenv('DB_PORT') ?: 3306)
);
$conn->set_charset('utf8mb4');

// Keep older local imports compatible with profile and appointment status features.
$profileColumn = $conn->query("SHOW COLUMNS FROM register LIKE 'profile_pic'");
if ($profileColumn->num_rows === 0) $conn->query('ALTER TABLE register ADD COLUMN profile_pic VARCHAR(255) NULL');
$statusColumn = $conn->query("SHOW COLUMNS FROM appointment LIKE 'status'");
if ($statusColumn->num_rows === 0) $conn->query("ALTER TABLE appointment ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Pending'");

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']), 'samesite' => 'Lax']);
    session_start();
}
