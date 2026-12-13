<?php
require_once __DIR__ . '/../../src/api_helpers.php';
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
json_response(['token' => $_SESSION['csrf_token']]);
