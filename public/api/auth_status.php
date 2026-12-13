<?php
require_once __DIR__ . '/../../src/api_helpers.php';
json_response(['authenticated' => !empty($_SESSION['user_id']), 'name' => $_SESSION['user_name'] ?? null]);
