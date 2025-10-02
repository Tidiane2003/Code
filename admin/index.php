<?php
session_start();
require_once __DIR__ . '/../config.php';
if(empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin - Dashboard</title></head><body>
<h1>Tableau de bord - ESMB</h1>
<ul>
  <li><a href="products.php">Gérer produits</a></li>
  <li><a href="devis.php">Voir devis</a></li>
  <li><a href="rendezvous.php">Rendez-vous</a></li>
  <li><a href="logout.php">Se déconnecter</a></li>
</ul>
</body></html>
