<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/db.php';
if(empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
$pdo = getPDO();
$totalDevis = $pdo->query('SELECT COUNT(*) as c FROM devis')->fetchColumn();
$sumDevis = $pdo->query('SELECT IFNULL(SUM(total_amount),0) as s FROM devis')->fetchColumn();
$upcoming = $pdo->query('SELECT * FROM rendezvous WHERE date >= CURDATE() ORDER BY date ASC LIMIT 5')->fetchAll();
$lowStock = $pdo->query('SELECT * FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 5')->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title></head><body>
<h1>Dashboard</h1>
<p>Total devis: <?=intval($totalDevis)?></p>
<p>Montant total devis: <?=number_format($sumDevis)?> XOF</p>
<h2>Rendez-vous à venir</h2>
<ul><?php foreach($upcoming as $r){ echo '<li>'.htmlspecialchars($r['date']).' '.htmlspecialchars($r['time']).' - '.htmlspecialchars($r['service']).'</li>'; } ?></ul>
<h2>Produits en stock faible (≤5)</h2>
<ul><?php foreach($lowStock as $p){ echo '<li>'.htmlspecialchars($p['name']).' - stock: '.intval($p['stock']).'</li>'; } ?></ul>
<p><a href="index.php">← Retour</a></p>
</body></html>
