<?php
require_once __DIR__ . '/../../src/api_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
require_csrf();
$name = trim($_POST['txt_fullname'] ?? '');
$email = filter_var(trim($_POST['txt_email'] ?? ''), FILTER_VALIDATE_EMAIL);
$contact = trim($_POST['txt_contact'] ?? '');
$plainPassword = $_POST['txt_password'] ?? '';
if ($name === '' || mb_strlen($name) > 255 || !$email || !preg_match('/^\d{7,15}$/', $contact) || strlen($plainPassword) < 8) {
    header('Location: ../pages/registration.html?error=validation'); exit;
}
$hash = password_hash($plainPassword, PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO register (full_name, email, contact, password) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssss', $name, $email, $contact, $hash);
try { $stmt->execute(); header('Location: ../pages/Login.html?registered=1'); }
catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1062) { header('Location: ../pages/registration.html?error=email'); }
    else { http_response_code(500); exit('Registration could not be completed. Please try again.'); }
}
