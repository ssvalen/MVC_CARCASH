<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Aplicación</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="http://localhost/Examen_parcial_progra4/public/css/styles.css">
</head>
<body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="?route=home">Examen parcial</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="?route=services">Servicios</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?route=products">Productos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?route=orders">Órdenes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?route=clients">Clientes</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div id="main-content" class="container mt-4">
