<?php

function setting(string $key, ?string $default = null): ?string
{
    static $cache = null;
    global $pdo;
    if ($cache === null) {
        $cache = [];
        try {
            $stmt = $pdo->query('SELECT setting_key, setting_value FROM settings');
            while ($row = $stmt->fetch()) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (PDOException $e) {
            return $default;
        }
    }
    return $cache[$key] ?? $default;
}

function clearSettingsCache(): void
{
    // Force reload on next call - hack via global
    $GLOBALS['_settings_cleared'] = true;
}

function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function formatPrice(float $amount): string
{
    $symbol = setting('currency_symbol', '₹');
    return $symbol . number_format($amount, 2);
}

function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', strtolower($text));
    return trim($text, '-') ?: 'item';
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return $token && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function cartSessionId(): string
{
    if (empty($_SESSION['cart_session'])) {
        $_SESSION['cart_session'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['cart_session'];
}

function getCartCount(): int
{
    global $pdo;
    $userId = currentUserId();
    $sessionId = cartSessionId();
    if ($userId) {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity),0) FROM cart_items WHERE user_id = ?');
        $stmt->execute([$userId]);
    } else {
        $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity),0) FROM cart_items WHERE session_id = ? AND user_id IS NULL');
        $stmt->execute([$sessionId]);
    }
    return (int) $stmt->fetchColumn();
}

function mergeGuestCart(int $userId): void
{
    global $pdo;
    $sessionId = cartSessionId();
    $stmt = $pdo->prepare('UPDATE cart_items SET user_id = ?, session_id = NULL WHERE session_id = ? AND user_id IS NULL');
    $stmt->execute([$userId, $sessionId]);
}

function calculateTax(float $subtotal): float
{
    $gst = (float) setting('tax_gst_percent', '18');
    $vat = (float) setting('tax_vat_percent', '0');
    return round($subtotal * ($gst + $vat) / 100, 2);
}

function generateOrderNumber(): string
{
    return 'OHY' . strtoupper(bin2hex(random_bytes(4))) . date('ymd');
}

function uploadFile(array $file, string $subdir, array $allowed = ['jpg','jpeg','png','gif','webp','zip','pdf']): ?string
{
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return null;
    $dir = BASE_PATH . '/uploads/' . $subdir;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
    $path = $dir . '/' . $name;
    if (move_uploaded_file($file['tmp_name'], $path)) {
        return 'uploads/' . $subdir . '/' . $name;
    }
    return null;
}

function productImage(?string $path): string
{
    if ($path && file_exists(BASE_PATH . '/' . $path)) {
        return APP_URL . '/' . $path;
    }
    return 'https://placehold.co/400x300/1a1a2e/eee?text=Product';
}

function isMobileRequest(): bool
{
    return isset($_SERVER['HTTP_USER_AGENT']) && preg_match('/Mobile|Android|iPhone|iPad/i', $_SERVER['HTTP_USER_AGENT']);
}

function pageTitle(string $title): string
{
    return e($title) . ' | ' . e(setting('site_name', 'ohhyess'));
}
