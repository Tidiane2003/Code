<?php
session_start();
require_once __DIR__ . '/../config.php';
if(empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../api/db.php';
$pdo = getPDO();
$r = $pdo->query('SELECT * FROM rendezvous ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Rendez-vous</title></head><body>
<h1>Rendez-vous</h1><a href="index.php">← Retour</a>
<table border="1" cellpadding="6"><tr><th>ID</th><th>Date</th><th>Heure</th><th>Service</th><th>Nom</th></tr>
<?php foreach($r as $it): ?>
  <tr><td><?=$it['id']?></td><td><?=$it['date']?></td><td><?=$it['time']?></td><td><?=htmlspecialchars($it['service'])?></td><td><?=htmlspecialchars($it['name'])?></td></tr>
<?php endforeach; ?>
</table>
</body></html>
