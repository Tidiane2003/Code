<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/db.php';
$pdo = getPDO();
$data = json_decode(file_get_contents('php://input'), true);
if(!$data) { http_response_code(400); echo json_encode(['error'=>'no data']); exit; }
$ref = 'DEV'.time();
// compute total if items provided
$total = 0;
if(!empty($data['items']) && is_array($data['items'])){
    foreach($data['items'] as $it) $total += intval($it['price'])*intval($it['qty']);
}
$pdf_path = null;
// Try to generate server-side PDF if FPDF is available
if(file_exists(__DIR__ . '/../lib/fpdf.php')){
    require_once __DIR__ . '/../lib/fpdf.php';
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10,'Devis ESMB AUTOMOBILE',0,1);
    $pdf->SetFont('Arial','',12);
    $pdf->Cell(0,8,'Reference: ' . $ref,0,1);
    $pdf->Cell(0,8,'Nom: ' . ($data['customer_name'] ?? ''),0,1);
    $pdf->Cell(0,8,'Email: ' . ($data['email'] ?? ''),0,1);
    $pdf->Cell(0,8,'Tel: ' . ($data['phone'] ?? ''),0,1);
    $pdf->Ln(6);
    if(!empty($data['items'])){
        $pdf->Cell(0,8,'Items:',0,1);
        foreach($data['items'] as $it){
            $pdf->Cell(0,7,($it['name'] ?? '') . ' x'.intval($it['qty']) . ' - ' . number_format(intval($it['price'])) . ' XOF',0,1);
        }
    }
    $pdf->Ln(6);
    $pdf->Cell(0,8,'Total: ' . number_format($total) . ' XOF',0,1);
    $uploadsDir = __DIR__ . '/../uploads/devis';
    if(!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
    $pdfFile = $uploadsDir . '/' . $ref . '.pdf';
    $pdf->Output('F', $pdfFile);
    $pdf_path = 'uploads/devis/' . $ref . '.pdf';
}
$stmt = $pdo->prepare('INSERT INTO devis (reference,customer_name,email,phone,service,description,total_amount,pdf_path,status) VALUES (?,?,?,?,?,?,?,?,?)');
$stmt->execute([$ref,$data['customer_name'],$data['email'],$data['phone'],$data['service'],$data['description'],$total,$pdf_path??null,'pending']);
$devis_id = $pdo->lastInsertId();
if(!empty($data['items']) && is_array($data['items'])){
    $ins = $pdo->prepare('INSERT INTO devis_items (devis_id,product_id,name,qty,price) VALUES (?,?,?,?,?)');
    foreach($data['items'] as $it){
        $ins->execute([$devis_id,$it['product_id']??null,$it['name'],$it['qty'],$it['price']]);
    }
}
echo json_encode(['ok'=>true,'devis_id'=>$devis_id,'reference'=>$ref,'pdf_path'=>$pdf_path]);
