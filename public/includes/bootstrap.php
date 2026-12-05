<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['httponly' => true, 'secure' => $secure, 'samesite' => 'Lax']);
    session_start();
}
require_once __DIR__ . '/../../config/db.php';

function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('انتهت صلاحية النموذج. ارجع وحاول مرة أخرى.');
    }
}
function current_vendor(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $stmt = db()->prepare("SELECT v.*, u.name, u.email FROM vendors v JOIN users u ON u.id = v.user_id WHERE v.user_id = ? AND v.status = 'active' LIMIT 1");
    $stmt->execute([(int)$_SESSION['user_id']]);
    return $stmt->fetch() ?: null;
}
function require_vendor(): array {
    $vendor = current_vendor();
    if (!$vendor) { header('Location: login.php'); exit; }
    return $vendor;
}
function phone_digits(string $phone): string { return preg_replace('/\D+/', '', $phone); }
