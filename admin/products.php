<?php
session_start();
require_once __DIR__ . '/../config.php';
if(empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../api/db.php';
$pdo = getPDO();
// handle add
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='add') {
    $stmt = $pdo->prepare('INSERT INTO products (sku,name,description,price,stock,image) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$_POST['sku'],$_POST['name'],$_POST['description'],intval($_POST['price']),intval($_POST['stock']),$_POST['image']]);
    header('Location: products.php'); exit;
}
$products = $pdo->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin - Produits</title></head><body>
<h1>Produits</h1>
<a href="index.php">← Retour</a>
<h2>Ajouter un produit</h2>
<form method="post">
  <input type="hidden" name="action" value="add">
  <label>SKU: <input name="sku"></label><br/>
  <label>Nom: <input name="name" required></label><br/>
  <label>Description: <textarea name="description"></textarea></label><br/>
  <label>Prix (XOF): <input name="price" type="number" required></label><br/>
  <label>Stock: <input name="stock" type="number" value="0"></label><br/>
  <label>Image (path): <input name="image" value="Img/part1.png"></label><br/>
  <button>Ajouter</button>
</form>
<h2>Liste</h2>
<table border="1" cellpadding="6">
  <tr><th>ID</th><th>Nom</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
  <?php foreach($products as $p): ?>
    <tr>
      <td><?=htmlspecialchars($p['id'])?></td>
      <td><?=htmlspecialchars($p['name'])?></td>
      <td><?=number_format($p['price'])?> XOF</td>
      <td><?=intval($p['stock'])?></td>
      <td><a href="edit_product.php?id=<?=$p['id']?>">Éditer</a> | <a href="delete_product.php?id=<?=$p['id']?>" onclick="return confirm('Supprimer ?')">Supprimer</a></td>
    </tr>
  <?php endforeach; ?>
</table>
</body></html>
