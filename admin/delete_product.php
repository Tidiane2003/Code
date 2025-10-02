<?php
session_start();
require_once __DIR__ . '/../config.php';
if(empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../api/db.php';
$pdo = getPDO();
$id = intval($_GET['id'] ?? 0);
if($id){
    $stmt = $pdo->prepare('DELETE FROM products WHERE id=?');
    $stmt->execute([$id]);
}
header('Location: products.php');
