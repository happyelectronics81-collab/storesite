<?php
require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();

$token = $_GET['token'] ?? '';
if (!$token) {
    http_response_code(400);
    die('Invalid download link');
}

$stmt = $pdo->prepare("SELECT dt.*, oi.product_id, p.digital_file, p.title 
    FROM download_tokens dt 
    JOIN order_items oi ON dt.order_item_id = oi.id 
    JOIN products p ON oi.product_id = p.id
    WHERE dt.token = ? AND dt.user_id = ?");
$stmt->execute([$token, currentUserId()]);
$row = $stmt->fetch();

if (!$row || !$row['digital_file']) {
    http_response_code(404);
    die('Download not found or access denied');
}

if ($row['expires_at'] && strtotime($row['expires_at']) < time()) {
    http_response_code(403);
    die('Download link has expired');
}

if ($row['max_downloads'] && $row['download_count'] >= $row['max_downloads']) {
    http_response_code(403);
    die('Download limit exceeded');
}

$filePath = BASE_PATH . '/' . $row['digital_file'];
if (!file_exists($filePath)) {
    http_response_code(404);
    die('File not found on server');
}

$pdo->prepare('UPDATE download_tokens SET download_count = download_count + 1 WHERE id = ?')->execute([$row['id']]);

$filename = basename($filePath);
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;
