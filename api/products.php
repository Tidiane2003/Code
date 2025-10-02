<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';
$pdo = getPDO();
$method = $_SERVER['REQUEST_METHOD'];
if($method === 'GET'){
    $stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
    echo json_encode($stmt->fetchAll());
} elseif($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $stmt = $pdo->prepare('INSERT INTO products (sku,name,description,price,stock,image) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$data['sku']??null,$data['name'],$data['description']??null,intval($data['price']??0),intval($data['stock']??0),$data['image']??null]);
    echo json_encode(['ok'=>true,'id'=>$pdo->lastInsertId()]);
} elseif($method === 'DELETE'){
    parse_str(file_get_contents('php://input'), $d);
    $id = intval($d['id']??0);
    if($id){ $stmt = $pdo->prepare('DELETE FROM products WHERE id=?'); $stmt->execute([$id]); echo json_encode(['ok'=>true]); }
    else echo json_encode(['error'=>'missing id']);
} else { http_response_code(405); echo json_encode(['error'=>'method']); }
