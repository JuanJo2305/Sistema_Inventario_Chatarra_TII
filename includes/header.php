<?php
// header.php
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ferro Construnorte</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Estilos personalizados opcionales -->
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
      <img src="img/logo_ferro.png" alt="Logo" width="40" height="40" class="me-2 rounded-circle border border-light">
      <span class="fw-bold">Ferro Construnorte</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php"><i class="bi bi-house-door-fill me-1"></i>Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'registrar.php' ? 'active' : '' ?>" href="registrar.php"><i class="bi bi-file-earmark-plus me-1"></i>Registro</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'inventario.php' ? 'active' : '' ?>" href="inventario.php"><i class="bi bi-box-seam me-1"></i>Inventario</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'salidas.php' ? 'active' : '' ?>" href="salidas.php"><i class="bi bi-truck me-1"></i>Salidas
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'reportes.php' ? 'active' : '' ?>" href="reportes.php"><i class="bi bi-bar-chart-line me-1"></i>Reportes</a>
        </li>
        <li><hr class="dropdown-divider d-lg-none"></li>
        <li class="nav-item">
          <a class="nav-link text-warning fw-semibold" href="index.php"><i class="bi bi-box-arrow-right me-1"></i>Salir</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
