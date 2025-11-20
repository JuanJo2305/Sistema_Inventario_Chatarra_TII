<?php 
    include 'includes/db.php'; 
    include 'includes/header.php';
?>

<div class="container mt-4">
    <h3 class="text-primary mb-4">Consulta de Inventario</h3>

    <!-- Combo para filtrar por estado -->
    <form method="GET" class="mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-auto">
                <label for="estado" class="col-form-label">Filtrar por estado:</label>
            </div>
            <div class="col-auto">
                <select name="estado" id="estado" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Todos --</option>
                    <option value="Ingresado" <?= (isset($_GET['estado']) && $_GET['estado'] === 'Ingresado') ? 'selected' : '' ?>>Ingresado</option>
                    <option value="Salida" <?= (isset($_GET['estado']) && $_GET['estado'] === 'Salida') ? 'selected' : '' ?>>Salida</option>
                </select>
            </div>
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Tipo de Chatarra</th>
                <th>Detalle</th>
                <th>Peso (kg)</th>
                <th>Fecha de Ingreso</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $estadoFiltro = isset($_GET['estado']) && !empty($_GET['estado']) ? $_GET['estado'] : null;

                $query = "
                        SELECT 
                            i.id, 
                            t.nombre AS tipo_chatarra, 
                            i.detalle, 
                            i.peso, 
                            i.fecha_ingreso, 
                            i.estado,
                            s.fecha_salida, 
                            e.nombre AS empresa,
                            c.nombre AS chofer,
                            v.placa AS vehiculo
                        FROM inventario i
                        JOIN tipos_chatarra t ON i.tipo_id = t.id
                        LEFT JOIN detalle_salida ds ON i.id = ds.inventario_id
                        LEFT JOIN salidas s ON ds.salida_id = s.id
                        LEFT JOIN choferes c ON s.chofer_id = c.id
                        LEFT JOIN empresas_transporte e ON c.empresa_id = e.id
                        LEFT JOIN vehiculos v ON c.vehiculo_id = v.id
                        ";


                if ($estadoFiltro) {
                    $query .= " WHERE i.estado = :estado";
                    $stmt = $pdo->prepare($query);
                    $stmt->bindParam(':estado', $estadoFiltro);
                    $stmt->execute();
                } else {
                    $query .= " ORDER BY i.fecha_ingreso DESC";
                    $stmt = $pdo->query($query);
                }

                $i = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . $i++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['tipo_chatarra']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['detalle']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['peso']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['fecha_ingreso']) . "</td>";
                    
                    if ($row['estado'] === 'Salida') {
                        $style = "background-color: #f8d7da; color: #842029;"; // rojo más oscuro, texto oscuro
                    } else {
                        $style = "background-color: #d1e7dd; color: #0f5132;"; // verde más claro, texto oscuro
                    }
                    echo "<td style='$style' class='fw-bold text-center'>" . htmlspecialchars($row['estado']) . "</td>";


                    // Acciones solo si es estado "Salida"
                    echo "<td class='text-center'>";
                    if ($row['estado'] === 'Salida') {
                        $modalId = "modalSalida_" . $row['id'];
                        echo "<button type='button' class='btn btn-outline-primary btn-sm' data-bs-toggle='modal' data-bs-target='#$modalId'>
                                <i class='bi bi-eye'></i>
                              </button>";

                        // MODAL
                        echo "
                        <div class='modal fade' id='$modalId' tabindex='-1' aria-labelledby='{$modalId}Label' aria-hidden='true'>
                            <div class='modal-dialog'>
                                <div class='modal-content'>
                                <div class='modal-header'>
                                    <h5 class='modal-title' id='{$modalId}Label'>Detalle de la Salida</h5>
                                    <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                                </div>
                                <div class='modal-body'>
                                    <p><strong>Empresa:</strong> " . htmlspecialchars($row['empresa'] ?? 'N/A') . "</p>
                                    <p><strong>Chofer:</strong> " . htmlspecialchars($row['chofer'] ?? 'N/A') . "</p>
                                    <p><strong>Vehículo:</strong> " . htmlspecialchars($row['vehiculo'] ?? 'N/A') . "</p>
                                    <p><strong>Fecha de salida:</strong> " . htmlspecialchars($row['fecha_salida'] ?? 'N/A') . "</p>
                                </div>
                                </div>
                            </div>
                        </div>                  
                        ";
                    } else {
                        echo "<span class='text-muted'>—</span>";
                    }
                    echo "</td>";

                    echo "</tr>";
                }
            } catch (PDOException $e) {
                echo "<tr><td colspan='7' class='text-danger'>Error al obtener datos: " . $e->getMessage() . "</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
