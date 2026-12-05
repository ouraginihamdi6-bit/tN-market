<?php
require_once __DIR__ . '/includes/bootstrap.php';
function current_customer(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $stmt=db()->prepare("SELECT id,name,email FROM users WHERE id=? AND role='customer' LIMIT 1");
    $stmt->execute([(int)$_SESSION['user_id']]); return $stmt->fetch() ?: null;
}
function cart_count(): int { $n=0; foreach(($_SESSION['cart']??[]) as $qty) $n+=(int)$qty; return $n; }
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart']=[];
