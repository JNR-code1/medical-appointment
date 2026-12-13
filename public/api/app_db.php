<?php
require_once __DIR__ . '/../../src/api_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error' => 'Method not allowed.'], 405);
require_user();
require_csrf();
$name = trim($_POST['full_name'] ?? '');
$birthdate = trim($_POST['birthdate'] ?? '');
$guardian = trim($_POST['guardian'] ?? '');
$date = trim($_POST['app_date'] ?? '');
$time = trim($_POST['time'] ?? '');
$contact = trim($_POST['contacts'] ?? '');
if ($name === '' || mb_strlen($name) > 255 || !valid_date($birthdate) || $guardian === '' || mb_strlen($guardian) > 255 || !valid_date($date) || !valid_time($time) || !preg_match('/^[0-9+() .-]{7,20}$/', $contact)) json_response(['error' => 'Check each field and enter valid appointment details.'], 422);
$birthdate = str_replace('-', '', $birthdate); // Existing SQL dump stores this field as BIGINT.
$stmt = $conn->prepare('INSERT INTO appointment (full_name, birthdate, guardian, app_date, time, contacts, email) VALUES (?, ?, ?, ?, ?, ?, ?)');
$email = $_SESSION['user_email'];
$stmt->bind_param('sisssss', $name, $birthdate, $guardian, $date, $time, $contact, $email);
$stmt->execute();
json_response(['success' => true, 'redirect' => 'app_suc.html'], 201);
?>
