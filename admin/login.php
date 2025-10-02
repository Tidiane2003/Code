<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../admin/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$u]);
    $user = $stmt->fetch();
    if ($user && password_verify($p, $user['password_hash'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_user'] = $user['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Identifiants invalides.';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin - Login</title></head><body>
<h1>Connexion admin</h1>
<?php if(!empty($error)) echo '<p style="color:red;">'.htmlspecialchars($error).'</p>'; ?>
<form method="post">
  <label>Utilisateur: <input name="username" /></label><br/>
  <label>Mot de passe: <input type="password" name="password" /></label><br/>
  <button>Se connecter</button>
</form>
</body></html>
