<?php
require_once __DIR__ . '/../../src/api_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error' => 'Method not allowed.'], 405);
require_user();
require_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) json_response(['error' => 'Invalid appointment.'], 422);
$stmt = $conn->prepare("DELETE FROM appointment WHERE id = ? AND email = ? AND status <> 'Confirmed'");
$stmt->bind_param('is', $id, $_SESSION['user_email']);
$stmt->execute();
if (!$stmt->affected_rows) json_response(['error' => 'Appointment not found, or it has already been confirmed.'], 404);
json_response(['success' => true]);
