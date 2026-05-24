<?php

function getCartItemsForCheckout(): array
{
    global $pdo;
    $userId = currentUserId();
    if (!$userId) return [];
    $stmt = $pdo->prepare("SELECT ci.*, p.title, p.slug, p.price, p.id as product_id FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id WHERE ci.user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function applyCoupon(string $code, float $subtotal, int $userId): array
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1");
    $stmt->execute([strtoupper(trim($code))]);
    $coupon = $stmt->fetch();
    if (!$coupon) return ['valid' => false, 'message' => 'Invalid coupon code', 'discount' => 0, 'coupon' => null];
    if ($coupon['expires_at'] && strtotime($coupon['expires_at']) < time()) {
        return ['valid' => false, 'message' => 'Coupon has expired', 'discount' => 0, 'coupon' => null];
    }
    if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
        return ['valid' => false, 'message' => 'Coupon usage limit reached', 'discount' => 0, 'coupon' => null];
    }
    if ($subtotal < (float)$coupon['min_order']) {
        return ['valid' => false, 'message' => 'Minimum order not met', 'discount' => 0, 'coupon' => null];
    }
    $discount = $coupon['type'] === 'percentage'
        ? round($subtotal * $coupon['value'] / 100, 2)
        : min((float)$coupon['value'], $subtotal);
    return ['valid' => true, 'message' => 'Coupon applied', 'discount' => $discount, 'coupon' => $coupon];
}

function createOrderFromCart(int $userId, ?array $coupon, float $discount): ?array
{
    global $pdo;
    $items = getCartItemsForCheckout();
    if (empty($items)) return null;

    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $tax = calculateTax($subtotal - $discount);
    $total = max(0, $subtotal - $discount + $tax);
    $gateway = setting('payment_gateway', 'razorpay');
    $orderNumber = generateOrderNumber();

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO orders (order_number, user_id, subtotal, discount, tax_amount, total, coupon_id, coupon_code, payment_gateway, payment_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([
            $orderNumber, $userId, $subtotal, $discount, $tax, $total,
            $coupon['id'] ?? null, $coupon['code'] ?? null, $gateway
        ]);
        $orderId = (int)$pdo->lastInsertId();

        foreach ($items as $item) {
            $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_title, price) VALUES (?, ?, ?, ?)")
                ->execute([$orderId, $item['product_id'], $item['title'], $item['price']]);
            $pdo->prepare('UPDATE products SET popularity = popularity + 1 WHERE id = ?')->execute([$item['product_id']]);
        }

        if ($coupon) {
            $pdo->prepare('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?')->execute([$coupon['id']]);
            $pdo->prepare('INSERT INTO coupon_usages (coupon_id, user_id, order_id) VALUES (?, ?, ?)')
                ->execute([$coupon['id'], $userId, $orderId]);
        }

        $pdo->prepare('DELETE FROM cart_items WHERE user_id = ?')->execute([$userId]);
        $pdo->commit();

        return [
            'id' => $orderId,
            'order_number' => $orderNumber,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
            'gateway' => $gateway,
        ];
    } catch (Exception $e) {
        $pdo->rollBack();
        return null;
    }
}

function completeOrderPayment(int $orderId, string $transactionId): bool
{
    global $pdo;
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'paid', transaction_id = ? WHERE id = ?");
    $stmt->execute([$transactionId, $orderId]);
    if ($stmt->rowCount() === 0) return false;

    $items = $pdo->prepare('SELECT oi.id, oi.product_id, o.user_id FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE oi.order_id = ?');
    $items->execute([$orderId]);
    $expiryHours = (int) setting('download_expiry_hours', '72');
    $expires = $expiryHours > 0 ? date('Y-m-d H:i:s', strtotime("+{$expiryHours} hours")) : null;

    while ($row = $items->fetch()) {
        $token = bin2hex(random_bytes(32));
        $pdo->prepare('INSERT INTO download_tokens (order_item_id, user_id, token, expires_at) VALUES (?, ?, ?, ?)')
            ->execute([$row['id'], $row['user_id'], $token, $expires]);
    }
    return true;
}
