<?php
include '../config/db.php';

// Crear habilidad
if (isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $conn->query("INSERT INTO habilidades (id_usuario, nombre, descripcion) VALUES (1, '$nombre', '$descripcion')");
}

// Eliminar habilidad
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM habilidades WHERE id_habilidad=$id");
}

// Editar habilidad
if (isset($_POST['editar'])) {
    $id = $_POST['id_habilidad'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $conn->query("UPDATE habilidades SET nombre='$nombre', descripcion='$descripcion' WHERE id_habilidad=$id");
}

// Obtener habilidades
$result = $conn->query("SELECT * FROM habilidades WHERE id_usuario=1");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Habilidades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h1>Gestionar Habilidades</h1>

    <!-- Crear nueva habilidad -->
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" name="nombre" class="form-control" placeholder="Nombre habilidad" required>
        </div>
        <div class="col-md-6">
            <input type="text" name="descripcion" class="form-control" placeholder="Descripción" required>
        </div>
        <div class="col-md-2">
            <button type="submit" name="crear" class="btn btn-success w-100">Agregar</button>
        </div>
    </form>

    <!-- Tabla habilidades -->
    <table class="table table-bordered">
        <thead>
            <tr><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['descripcion']; ?></td>
                <td>
                    <!-- Formulario editar -->
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="id_habilidad" value="<?php echo $row['id_habilidad']; ?>">
                        <input type="hidden" name="nombre" value="<?php echo $row['nombre']; ?>">
                        <input type="hidden" name="descripcion" value="<?php echo $row['descripcion']; ?>">
                        <button type="submit" name="editando" class="btn btn-warning btn-sm">Editar</button>
                    </form>
                    <a href="?delete=<?php echo $row['id_habilidad']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
            </tr>
            <!-- Mostrar formulario de edición si se presiona Editar -->
            <?php if (isset($_POST['editando']) && $_POST['id_habilidad'] == $row['id_habilidad']): ?>
            <tr>
                <td colspan="3">
                    <form method="POST" class="row g-3">
                        <input type="hidden" name="id_habilidad" value="<?php echo $row['id_habilidad']; ?>">
                        <div class="col-md-4">
                            <input type="text" name="nombre" class="form-control" value="<?php echo $row['nombre']; ?>">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="descripcion" class="form-control" value="<?php echo $row['descripcion']; ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="editar" class="btn btn-primary w-100">Guardar</button>
                        </div>
                    </form>
                </td>
            </tr>
            <?php endif; ?>
        <?php endwhile; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary">Volver</a>
</div>
</body>
</html>
