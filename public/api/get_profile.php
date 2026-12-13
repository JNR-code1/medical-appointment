<?php
require_once __DIR__ . '/../../src/api_helpers.php';
require_user();
$stmt = $conn->prepare('SELECT full_name, email, contact, profile_pic FROM register WHERE id = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) json_response(['error' => 'Profile not found.'], 404);
$user['profile_pic'] = $user['profile_pic'] ?: '../assets/images/profile.png';
json_response(['user' => $user]);
