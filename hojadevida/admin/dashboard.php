<?php include '../config/db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h1 class="mb-4">Panel de Administración</h1>

    <div class="list-group">
        <a href="usuarios.php" class="list-group-item list-group-item-action">Editar Usuario</a>
        <a href="habilidades.php" class="list-group-item list-group-item-action">Gestionar Habilidades</a>
        <a href="proyectos.php" class="list-group-item list-group-item-action">Gestionar Proyectos</a>
    </div>

    <div class="mt-4">
        <a href="../index.php" class="btn btn-secondary">Volver al sitio</a>
    </div>
</div>
</body>
</html>
