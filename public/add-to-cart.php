<?php
require_once __DIR__ . '/includes/customer.php';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$id=filter_input(INPUT_POST,'product_id',FILTER_VALIDATE_INT);$qty=max(1,min(20,(int)($_POST['quantity']??1)));try{$stmt=db()->prepare("SELECT p.id FROM products p JOIN vendors v ON v.id=p.vendor_id WHERE p.id=? AND p.is_active=1 AND v.status='active'");$stmt->execute([$id]);if($stmt->fetch())$_SESSION['cart'][$id]=min(20,(int)($_SESSION['cart'][$id]??0)+$qty);}catch(Throwable $e){}header('Location: cart.php');exit;}
