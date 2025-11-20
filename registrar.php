<?php
include 'includes/db.php';
include 'includes/header.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tipo_id = $_POST['tipo_chatarra'] ?? '';
    $detalle = $_POST['detalle'] ?? '';
    $peso = $_POST['peso'] ?? '';
    $fecha = $_POST['fecha'] ?? '';

    if ($tipo_id && $detalle && $peso && $fecha) {
        try {
            // Insertar directamente en inventario
            $sql = "INSERT INTO inventario (tipo_id, detalle, peso, fecha_ingreso, estado) 
                    VALUES (:tipo_id, :detalle, :peso, :fecha_ingreso, 'Ingresado')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tipo_id' => $tipo_id,
                ':detalle' => $detalle,
                ':peso' => $peso,
                ':fecha_ingreso' => $fecha
            ]);

            echo "<div class='alert alert-success text-center'>Registro guardado exitosamente.</div>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger text-center'>Error al guardar: " . $e->getMessage() . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger text-center'>Todos los campos son obligatorios.</div>";
    }
}
?>

<div class="container mt-4">
    <h3 class="text-primary mb-4">Registro de Chatarra</h3>

    <form method="post" action="registrar.php">
        <?php
            $tipos = $pdo->query("SELECT id, nombre FROM tipos_chatarra")->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <div class="mb-3">
            <label for="tipo_chatarra" class="form-label">Tipo de chatarra</label>
            <select class="form-control" id="tipo_chatarra" name="tipo_chatarra" required>
                <option value="" disabled selected>Selecciona un tipo</option>
                <?php foreach ($tipos as $row): ?>
                    <option value="<?= htmlspecialchars($row['id']) ?>">
                        <?= htmlspecialchars($row['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="detalle" class="form-label">Detalle</label>
            <textarea class="form-control" id="detalle" name="detalle" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="peso" class="form-label">Peso (kg)</label>
            <input type="number" class="form-control" id="peso" name="peso" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="fecha" class="form-label">Fecha de ingreso</label>
            <input type="date" class="form-control" id="fecha" name="fecha" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
