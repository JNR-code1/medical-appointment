<?php
require_once __DIR__ . '/db_connection.php';

function json_response(array $payload, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function require_user(): void {
    if (empty($_SESSION['user_id'])) json_response(['error' => 'Please log in to continue.'], 401);
}

function require_admin(): void {
    if (empty($_SESSION['admin_id'])) json_response(['error' => 'Administrator access is required.'], 401);
}

function require_csrf(): void {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        json_response(['error' => 'Your session expired. Refresh the page and try again.'], 403);
    }
}

function valid_date(string $date): bool {
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);
    return $parsed && $parsed->format('Y-m-d') === $date;
}

function valid_time(string $time): bool {
    return (bool) preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $time);
}
