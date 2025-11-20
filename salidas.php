<?php
include 'includes/db.php';
include 'includes/header.php';

// Ítems "Ingresado"
$itemsStmt = $pdo->query("
    SELECT i.id, i.detalle, i.peso, i.fecha_ingreso, t.nombre AS tipo
    FROM inventario i
    JOIN tipos_chatarra t ON i.tipo_id = t.id
    WHERE i.estado = 'Ingresado'
");
$items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);

// Empresas de transporte
$empresasStmt = $pdo->query("SELECT * FROM empresas_transporte");
$empresas = $empresasStmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container mt-5">
    <h3 class="mb-4">Dar salida de inventario</h3>

    <form method="POST" action="procesar_salida.php" id="formSalida">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th></th>
                    <th>Tipo</th>
                    <th>Detalle</th>
                    <th>Peso (kg)</th>
                    <th>Fecha Ingreso</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $row) { ?>
                    <tr>
                        <td><input type="checkbox" name="items[]" value="<?= $row['id'] ?>"></td>
                        <td><?= $row['tipo'] ?></td>
                        <td><?= $row['detalle'] ?></td>
                        <td><?= $row['peso'] ?></td>
                        <td><?= $row['fecha_ingreso'] ?></td>
                    </tr>
                <?php } ?>

            </tbody>
        </table>

        <button type="button" class="btn btn-primary" id="abrirModalBtn">
            Dar Salida
        </button>



        <!-- Modal -->
        <div class="modal fade" id="modalSalida" tabindex="-1" aria-labelledby="modalSalidaLabel" aria-hidden="true">
            <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Asignar Transporte</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="selected_items" id="selectedItemsInput">

                            <div class="mb-3">
                                <label>Factura</label>
                                <input type="text" name="factura" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>Empresa de Transporte</label>
                                <select name="empresa_id" id="empresaSelect" class="form-control" required>
                                    <option value="">Seleccione...</option>
                                    <?php foreach ($empresas as $row) { ?>
                                        <option value="<?= $row['id'] ?>"><?= $row['nombre'] ?></option>
                                    <?php } ?>

                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Chofer</label>
                                <select name="chofer_id" id="choferSelect" class="form-control" required>
                                    <option value="">Seleccione una empresa</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Placa del vehículo</label>
                                <input type="text" id="vehiculoPlaca" class="form-control" disabled>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Confirmar Salida</button>
                        </div>
                    </div>
                </div>
        </div>
    </form>
</div>

<script>

document.getElementById('abrirModalBtn').addEventListener('click', function (e) {
    e.preventDefault();

    const seleccionados = Array.from(document.querySelectorAll('input[name="items[]"]:checked'))
        .map(el => el.value);

    if (seleccionados.length === 0) {
        alert('Debes seleccionar al menos un ítem para dar salida.');
        return;
    }

    document.getElementById('selectedItemsInput').value = seleccionados.join(',');

    // Mostrar el modal manualmente
    const modal = new bootstrap.Modal(document.getElementById('modalSalida'));
    modal.show();
});


// Obtener choferes por empresa
document.getElementById('empresaSelect').addEventListener('change', function () {
    const empresaId = this.value;
    const choferSelect = document.getElementById('choferSelect');
    const vehiculoPlaca = document.getElementById('vehiculoPlaca');

    choferSelect.innerHTML = '<option value="">Cargando...</option>';
    vehiculoPlaca.value = '';

    if (empresaId) {
        fetch(`ajax_get_choferes.php?empresa_id=${empresaId}`)
            .then(res => res.json())
            .then(data => {
                choferSelect.innerHTML = '<option value="">Seleccione...</option>';
                data.forEach(chofer => {
                    const option = document.createElement('option');
                    option.value = chofer.id;
                    option.textContent = chofer.nombre;
                    option.dataset.placa = chofer.placa;
                    choferSelect.appendChild(option);
                });
            });
    } else {
        choferSelect.innerHTML = '<option value="">Seleccione una empresa</option>';
    }
});

// Mostrar placa del vehículo cuando se elige un chofer
document.getElementById('choferSelect').addEventListener('change', function () {
    const placa = this.options[this.selectedIndex]?.dataset?.placa || '';
    document.getElementById('vehiculoPlaca').value = placa;
});
</script>

<?php include 'includes/footer.php'; ?>
