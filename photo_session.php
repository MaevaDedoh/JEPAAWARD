<?php
session_start();
$c = $_SESSION['jepa_candidature'] ?? null;
if (!$c || empty($c['photo_filename'])) {
    http_response_code(404);
    exit;
}
$path = __DIR__ . '/uploads/' . basename($c['photo_filename']);
if (!is_file($path)) {
    http_response_code(404);
    exit;
}
$mime = $c['photo_mime'] ?? 'image/jpeg';
if (!in_array($mime, ['image/jpeg','image/png','image/webp'], true)) {
    http_response_code(403);
    exit;
}
header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
