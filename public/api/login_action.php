<?php
require_once __DIR__ . '/../../src/api_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
require_csrf();
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
if (!$email || $password === '') { header('Location: ../pages/Login.html?error=invalid'); exit; }
$stmt = $conn->prepare('SELECT id, full_name, email, password FROM register WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if ($user && password_verify($password, $user['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    header('Location: ../pages/Homepage.html'); exit;
}
header('Location: ../pages/Login.html?error=invalid');
