<?php
include 'includes/db.php';

$empresa_id = $_GET['empresa_id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT c.id, c.nombre, v.placa 
    FROM choferes c
    JOIN vehiculos v ON c.vehiculo_id = v.id
    WHERE c.empresa_id = :empresa_id
");
$stmt->execute([':empresa_id' => $empresa_id]);

$choferes = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($choferes);
