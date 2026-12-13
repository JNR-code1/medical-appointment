<?php
require_once __DIR__ . '/../../src/api_helpers.php';
require_user();
$stmt = $conn->prepare('SELECT id, full_name, guardian, app_date, TIME_FORMAT(time, "%H:%i") AS time, contacts, status FROM appointment WHERE email = ? ORDER BY app_date, time');
$stmt->bind_param('s', $_SESSION['user_email']);
$stmt->execute();
$result = $stmt->get_result();
json_response(['appointments' => $result->fetch_all(MYSQLI_ASSOC)]);
