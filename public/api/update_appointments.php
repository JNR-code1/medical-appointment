<?php
require_once __DIR__ . '/../../src/api_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error' => 'Method not allowed.'], 405);
require_user();
require_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$date = trim($_POST['app_date'] ?? '');
$time = trim($_POST['time'] ?? '');
if (!$id || !valid_date($date) || !valid_time($time)) json_response(['error' => 'Enter a valid appointment date and time.'], 422);
$stmt = $conn->prepare("UPDATE appointment SET app_date = ?, time = ? WHERE id = ? AND email = ? AND status <> 'Confirmed'");
$stmt->bind_param('ssis', $date, $time, $id, $_SESSION['user_email']);
$stmt->execute();
if (!$stmt->affected_rows) {
    $check = $conn->prepare("SELECT id FROM appointment WHERE id = ? AND email = ? AND status <> 'Confirmed'");
    $check->bind_param('is', $id, $_SESSION['user_email']);
    $check->execute();
    if (!$check->get_result()->num_rows) json_response(['error' => 'Appointment not found, or it has already been confirmed.'], 404);
}
json_response(['success' => true]);
