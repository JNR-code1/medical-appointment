<?php
require_once __DIR__ . '/../../src/api_helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(['error' => 'Method not allowed.'], 405);
require_admin();
require_csrf();
$_SESSION = [];
session_destroy();
json_response(['success' => true]);
