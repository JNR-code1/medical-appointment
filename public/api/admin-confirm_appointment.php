<?php
require_once __DIR__ . '/../../src/api_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error' => 'Method not allowed.'], 405);
require_admin();
require_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) json_response(['error' => 'Invalid appointment.'], 422);
$stmt = $conn->prepare("UPDATE appointment SET status = 'Confirmed' WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
if (!$stmt->affected_rows) json_response(['error' => 'Appointment could not be confirmed.'], 404);
json_response(['success' => true]);
