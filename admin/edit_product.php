<?php
session_start();
require_once __DIR__ . '/../config.php';
if(empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../api/db.php';
$pdo = getPDO();
$id = intval($_GET['id'] ?? 0);
if(!$id) { header('Location: products.php'); exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $stmt = $pdo->prepare('UPDATE products SET sku=?,name=?,description=?,price=?,stock=?,image=? WHERE id=?');
    $stmt->execute([$_POST['sku'],$_POST['name'],$_POST['description'],intval($_POST['price']),intval($_POST['stock']),$_POST['image'],$id]);
    header('Location: products.php'); exit;
}
$p = $pdo->prepare('SELECT * FROM products WHERE id=?');
$p->execute([$id]); $prod = $p->fetch();
if(!$prod){ echo 'Produit introuvable'; exit; }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Éditer produit</title></head><body>
<h1>Éditer</h1>
<form method="post">
  <label>SKU: <input name="sku" value="<?=htmlspecialchars($prod['sku'])?>"></label><br/>
  <label>Nom: <input name="name" value="<?=htmlspecialchars($prod['name'])?>"></label><br/>
  <label>Description:<textarea name="description"><?=htmlspecialchars($prod['description'])?></textarea></label><br/>
  <label>Prix: <input name="price" type="number" value="<?=$prod['price']?>"></label><br/>
  <label>Stock: <input name="stock" type="number" value="<?=$prod['stock']?>"></label><br/>
  <label>Image: <input name="image" value="<?=htmlspecialchars($prod['image'])?>"></label><br/>
  <button>Enregistrer</button>
</form>
</body></html>
