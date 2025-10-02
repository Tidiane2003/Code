<?php
// init_admin.php - exécuter une fois depuis le navigateur ou CLI pour créer un admin.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../api/db.php';
$pdo = getPDO();
$username = 'admin';
$password = 'ChangeMe123!'; // change this après l'initialisation
$hash = password_hash($password, PASSWORD_DEFAULT);
// Check if exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
$stmt->execute([$username]);
if($stmt->fetch()){
    echo "Utilisateur 'admin' existe déjà.\n";
    exit;
}
$ins = $pdo->prepare('INSERT INTO users (username,password_hash,display_name) VALUES (?,?,?)');
$ins->execute([$username,$hash,'Administrateur']);
echo "Admin créé. Username: $username, Password: $password - changez le mot de passe immédiatement via l'admin.";
