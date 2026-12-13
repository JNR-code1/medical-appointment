<?php
require_once __DIR__ . '/../../src/api_helpers.php';
require_user();
$stmt = $conn->prepare("SELECT full_name, app_date, time, status FROM appointment WHERE email = ? AND status = 'Confirmed' ORDER BY app_date DESC, time DESC");
$stmt->bind_param('s', $_SESSION['user_email']);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$notifications = array_map(static fn($row) => ['message' => 'Your appointment for ' . $row['full_name'] . ' has been confirmed.', 'date' => $row['app_date'] . ' ' . $row['time']], $rows);
json_response(['notifications' => $notifications]);
