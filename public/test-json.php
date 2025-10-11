<?php
// Test script to debug content-type issue
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

echo json_encode([
    'success' => true,
    'message' => 'Direct PHP test',
    'headers' => getallheaders(),
    'php_version' => phpversion(),
    'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'
]);