<?php

function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) return null;
    global $pdo;
    static $user = null;
    if ($user === null) {
        $stmt = $pdo->prepare('SELECT id, name, email, is_blocked FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
        if ($user && $user['is_blocked']) {
            logoutUser();
            return null;
        }
    }
    return $user;
}

function currentUserId(): ?int
{
    return currentUser()['id'] ?? null;
}

function requireLogin(): void
{
    if (!currentUser()) {
        flash('warning', 'Please login to continue.');
        redirect(APP_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

function loginUser(int $userId): void
{
    $_SESSION['user_id'] = $userId;
    mergeGuestCart($userId);
}

function logoutUser(): void
{
    unset($_SESSION['user_id']);
}

function currentAdmin(): ?array
{
    if (empty($_SESSION['admin_id'])) return null;
    global $pdo;
    static $admin = null;
    if ($admin === null) {
        $stmt = $pdo->prepare('SELECT id, name, email, role FROM admins WHERE id = ?');
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch() ?: null;
    }
    return $admin;
}

function requireAdmin(): void
{
    if (!currentAdmin()) {
        redirect(APP_URL . '/admin/login.php');
    }
}

function requireSuperAdmin(): void
{
    requireAdmin();
    if (currentAdmin()['role'] !== 'super_admin') {
        flash('danger', 'Access denied. Super admin only.');
        redirect(APP_URL . '/admin/index.php');
    }
}

function isSuperAdmin(): bool
{
    return currentAdmin() && currentAdmin()['role'] === 'super_admin';
}
