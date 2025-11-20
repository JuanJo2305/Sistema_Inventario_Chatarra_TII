<?php
session_start();


// Redirige si no hay sesión activa
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

include 'includes/header.php';

?>

<div class="container mt-4">
    <h3 class="text-primary">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h3>

    <div class="alert alert-info mt-4 shadow-sm" role="alert">
        <strong>FERRO CONSTRUNORTE S.A.C.</strong> es una empresa peruana dedicada a la recolección, clasificación y comercialización de chatarra metálica ferrosa y no ferrosa.
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100 border-primary shadow-sm">
                <div class="card-header bg-primary text-white">🎯 Visión</div>
                <div class="card-body">
                    <p>Ser la empresa líder en gestión de residuos metálicos del norte peruano, reconocida por su compromiso ambiental, eficiencia operativa y responsabilidad social.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-success shadow-sm">
                <div class="card-header bg-success text-white">📌 Misión</div>
                <div class="card-body">
                    <p>Proveer servicios confiables de acopio y gestión de chatarra, impulsando la sostenibilidad mediante prácticas responsables y el uso de tecnología.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-white">📍 Ubicación</div>
                <div class="card-body">
                    <p><strong>Dirección:</strong> AV. VICTOR RAUL HAYA DE LA TORRE, PRIMERO DE MAYO MZ. C'</p>
                    <div class="ratio ratio-16x9">
                        <iframe
                            src="https://www.google.com/maps?q=-9.113562,-78.5439014&hl=es&z=16&output=embed"
                            width="100%" height="350"
                            style="border:0;" allowfullscreen
                            loading="lazy">
                        </iframe>
                    </div> 
                </div>
            </div>
        </div>
    </div>

    <hr class="mb-4">

    <div class="row">
        <div class="col-md-4">
            <a href="registrar.php" class="btn btn-outline-primary w-100 mb-3">Registrar Chatarra</a>
        </div>
        <div class="col-md-4">
            <a href="inventario.php" class="btn btn-outline-primary w-100 mb-3">Consultar Inventario</a>
        </div>
        <div class="col-md-4">
            <a href="reportes.php" class="btn btn-outline-primary w-100 mb-3">Ver Reportes</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
