<?php
require 'includes/db.php';
require 'includes/header.php';

// Fechas para filtros
$hoy = date('Y-m-d');
$inicioMes = date('Y-m-01');
$hace30dias = date('Y-m-d', strtotime('-30 days'));

// 1. Ingreso Total del mes
$stmt = $pdo->prepare("SELECT SUM(peso) FROM inventario WHERE estado = 'Ingresado' AND fecha_ingreso BETWEEN ? AND ?");
$stmt->execute([$inicioMes, $hoy]);
$ingresoTotal = $stmt->fetchColumn() ?: 0;

// 2. Stock Actual (items que no han salido)
$stmt = $pdo->query("SELECT SUM(peso) FROM inventario WHERE estado = 'Ingresado'");
$stockActual = $stmt->fetchColumn() ?: 0;

// 3. Salidas del mes
$stmt = $pdo->prepare("
    SELECT SUM(i.peso) 
    FROM detalle_salida ds
    JOIN inventario i ON ds.inventario_id = i.id
    JOIN salidas s ON ds.salida_id = s.id
    WHERE s.fecha_salida BETWEEN ? AND ?
");
$stmt->execute([$inicioMes, $hoy]);
$salidasMes = $stmt->fetchColumn() ?: 0;

// 4. Historial reciente (últimos 5 ingresos y salidas)
$stmt = $pdo->query("
    (
        SELECT fecha_ingreso AS fecha, tipos_chatarra.nombre AS tipo, 'Ingreso' AS movimiento, peso 
        FROM inventario 
        JOIN tipos_chatarra ON inventario.tipo_id = tipos_chatarra.id
        WHERE estado = 'Ingresado'
        ORDER BY fecha_ingreso DESC
        LIMIT 5
    )
    UNION ALL
    (
        SELECT s.fecha_salida AS fecha, tipos_chatarra.nombre AS tipo, 'Salida' AS movimiento, i.peso 
        FROM detalle_salida ds
        JOIN inventario i ON ds.inventario_id = i.id
        JOIN tipos_chatarra ON i.tipo_id = tipos_chatarra.id
        JOIN salidas s ON ds.salida_id = s.id
        ORDER BY s.fecha_salida DESC
        LIMIT 5
    )
    ORDER BY fecha DESC
");
$historial = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5. Datos para gráfico por tipo de chatarra
$stmt = $pdo->query("
    SELECT tipos_chatarra.nombre AS tipo, SUM(peso) AS total 
    FROM inventario
    JOIN tipos_chatarra ON inventario.tipo_id = tipos_chatarra.id
    GROUP BY tipos_chatarra.nombre
");
$tipos = [];
$pesos = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $tipos[] = $row['tipo'];
    $pesos[] = $row['total'];
}
?>

<div class="container mt-4">

    <h3 class="text-primary mb-4">📊 Reportes de Inventario</h3>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Ingreso Total</h5>
                    <p class="card-text fs-4"><?= number_format($ingresoTotal, 2) ?> kg</p>
                    <p class="card-text"><small>Del <?= $inicioMes ?> al <?= $hoy ?></small></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Stock Actual</h5>
                    <p class="card-text fs-4"><?= number_format($stockActual, 2) ?> kg</p>
                    <p class="card-text"><small>Actualizado al <?= date('d/m/Y') ?></small></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Salidas del mes</h5>
                    <p class="card-text fs-4"><?= number_format($salidasMes, 2) ?> kg</p>
                    <p class="card-text"><small>Últimos 30 días</small></p>
                </div>
            </div>
        </div>
    </div>

    <h5 class="text-secondary mt-4 mb-2">Historial reciente</h5>
    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Fecha</th>
                <th>Tipo de Chatarra</th>
                <th>Movimiento</th>
                <th>Cantidad (kg)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($historial)) : ?>
                <?php foreach ($historial as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['fecha']) ?></td>
                        <td><?= htmlspecialchars($row['tipo']) ?></td>
                        <td><?= htmlspecialchars($row['movimiento']) ?></td>
                        <td><?= number_format($row['peso'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center">Sin movimientos recientes.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h5 class="text-secondary mt-5">Resumen por Tipo (Gráfico)</h5>
    <canvas id="graficoChatarra" height="100"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('graficoChatarra').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($tipos) ?>,
                datasets: [{
                    label: 'Cantidad (kg)',
                    data: <?= json_encode($pesos) ?>,
                    backgroundColor: [
                        '#00BFFF', '#66CC00', '#FFA500', '#6C757D',
                        '#FF6384', '#36A2EB', '#FFCE56', '#9966FF'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Volumen por Tipo de Chatarra'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</div>

<?php require 'includes/footer.php'; ?>

