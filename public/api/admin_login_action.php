<?php
require_once __DIR__ . '/../../src/api_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
require_csrf();
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$stmt = $conn->prepare('SELECT id, username, password FROM admins WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
if ($admin && password_verify($password, $admin['password'])) {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int)$admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    header('Location: ../pages/admin_dashboard.php'); exit;
}
header('Location: ../pages/admin_login.html?error=invalid');
