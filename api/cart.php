<?php
require_once __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? 'add';
$productId = (int)($_POST['product_id'] ?? 0);

if ($action === 'add' && $productId) {
    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 'active'");
    $stmt->execute([$productId]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }

    $userId = currentUserId();
    $sessionId = cartSessionId();

    if ($userId) {
        $check = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?');
        $check->execute([$userId, $productId]);
    } else {
        $check = $pdo->prepare('SELECT id, quantity FROM cart_items WHERE session_id = ? AND user_id IS NULL AND product_id = ?');
        $check->execute([$sessionId, $productId]);
    }
    $existing = $check->fetch();

    if ($existing) {
        $pdo->prepare('UPDATE cart_items SET quantity = quantity + 1 WHERE id = ?')->execute([$existing['id']]);
    } else {
        $pdo->prepare('INSERT INTO cart_items (user_id, session_id, product_id, quantity) VALUES (?, ?, ?, 1)')
            ->execute([$userId, $userId ? null : $sessionId, $productId]);
    }

    echo json_encode(['success' => true, 'count' => getCartCount()]);
    exit;
}

echo json_encode(['success' => false, 'count' => getCartCount()]);
