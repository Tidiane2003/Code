<?php
session_start();
require_once __DIR__ . '/../config.php';
if(empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../api/db.php';
$pdo = getPDO();
$devis = $pdo->query('SELECT * FROM devis ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Devis</title></head><body>
<h1>Devis reçus</h1><a href="index.php">← Retour</a>
<table border="1" cellpadding="6"><tr><th>ID</th><th>Ref</th><th>Client</th><th>Total</th><th>Status</th><th>PDF</th></tr>
<?php foreach($devis as $d): ?>
  <tr>
    <td><?=$d['id']?></td>
    <td><?=htmlspecialchars($d['reference'])?></td>
    <td><?=htmlspecialchars($d['customer_name'])?></td>
    <td><?=number_format($d['total_amount'])?> XOF</td>
    <td><?=htmlspecialchars($d['status'])?></td>
    <td><?php if($d['pdf_path']) echo '<a href="../'.htmlspecialchars($d['pdf_path']).'" target="_blank">Voir PDF</a>'; ?></td>
  </tr>
<?php endforeach; ?>
</table>
</body></html>
