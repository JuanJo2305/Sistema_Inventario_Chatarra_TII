<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fecha_salida = date('Y-m-d');  // o $_POST['fecha_salida'] si deseas usar un campo visible
        $factura = $_POST['factura'] ?? '';
        $chofer_id = $_POST['chofer_id'] ?? '';
        $selectedItemsRaw = $_POST['selected_items'] ?? '';
        $items = array_filter(explode(',', $selectedItemsRaw), 'is_numeric');

        if (empty($factura) || empty($chofer_id) || empty($items)) {
            throw new Exception('Faltan datos obligatorios.');
        }

        $pdo->beginTransaction();

        // Insertar en salidas
        $stmt = $pdo->prepare("INSERT INTO salidas (fecha_salida, factura, chofer_id) VALUES (?, ?, ?)");
        $stmt->execute([$fecha_salida, $factura, $chofer_id]);
        $salida_id = $pdo->lastInsertId();

        // Insertar en detalle_salida y actualizar inventario
        $stmtDetalle = $pdo->prepare("INSERT INTO detalle_salida (salida_id, inventario_id) VALUES (?, ?)");
        $stmtInventario = $pdo->prepare("UPDATE inventario SET estado = 'Salida' WHERE id = ?");

        foreach ($items as $inventario_id) {
            $stmtDetalle->execute([$salida_id, $inventario_id]);
            $stmtInventario->execute([$inventario_id]);
        }

        $pdo->commit();

        // Redireccionar o mostrar mensaje
        header("Location: salidas.php?msg=salida_exitosa");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<div class='alert alert-danger'>Error al registrar salida: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
} else {
    echo "Acceso no permitido.";
}
