<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax', 'path' => '/']);
    session_start();
}
function requireLogin(): void {
    if (empty($_SESSION['userId']) || !in_array($_SESSION['role'] ?? null, ['Admin', 'Customer'], true)) { header('Location: login.php'); exit; }
}
function requireRole(string $role): void {
    requireLogin();
    if ($_SESSION['role'] !== $role) { http_response_code(403); exit('Access denied.'); }
}
function csrfField(): string {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') . '">';
}
function verifyCsrf(): void {
    if (empty($_SESSION['csrf']) || !is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) { http_response_code(403); exit('Invalid form token. Please reload the page.'); }
}
