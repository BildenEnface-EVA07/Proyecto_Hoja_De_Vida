<?php
include '../config/db.php';

// Crear proyecto
if (isset($_POST['crear'])) {
    $titulo = $_POST['titulo'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $url = $_POST['url'];
    $imagen = $_POST['imagen'];
    $conn->query("INSERT INTO proyectos (id_usuario, titulo, categoria, descripcion, url, imagen) 
                  VALUES (1, '$titulo', '$categoria', '$descripcion', '$url', '$imagen')");
}

// Eliminar proyecto
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM proyectos WHERE id_proyecto=$id");
}

// Editar proyecto
if (isset($_POST['editar'])) {
    $id = $_POST['id_proyecto'];
    $titulo = $_POST['titulo'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $url = $_POST['url'];
    $imagen = $_POST['imagen'];
    $conn->query("UPDATE proyectos SET titulo='$titulo', categoria='$categoria', descripcion='$descripcion', url='$url', imagen='$imagen' WHERE id_proyecto=$id");
}

// Obtener proyectos
$result = $conn->query("SELECT * FROM proyectos WHERE id_usuario=1");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h1>Gestionar Proyectos</h1>

    <!-- Crear nuevo proyecto -->
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="titulo" class="form-control" placeholder="Título" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="categoria" class="form-control" placeholder="Categoría">
        </div>
        <div class="col-md-2">
            <input type="text" name="url" class="form-control" placeholder="URL proyecto">
        </div>
        <div class="col-md-2">
            <input type="text" name="imagen" class="form-control" placeholder="Imagen (ej: proyecto.png)">
        </div>
        <div class="col-md-12">
            <textarea name="descripcion" class="form-control" placeholder="Descripción"></textarea>
        </div>
        <div class="col-md-12">
            <button type="submit" name="crear" class="btn btn-success">Agregar Proyecto</button>
        </div>
    </form>

    <!-- Tabla proyectos -->
    <table class="table table-bordered">
        <thead>
            <tr><th>Título</th><th>Categoría</th><th>URL</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['titulo']; ?></td>
                <td><?php echo $row['categoria']; ?></td>
                <td><a href="<?php echo $row['url']; ?>" target="_blank">Ver</a></td>
                <td>
                    <!-- Botón editar -->
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="id_proyecto" value="<?php echo $row['id_proyecto']; ?>">
                        <input type="hidden" name="titulo" value="<?php echo $row['titulo']; ?>">
                        <input type="hidden" name="categoria" value="<?php echo $row['categoria']; ?>">
                        <input type="hidden" name="descripcion" value="<?php echo $row['descripcion']; ?>">
                        <input type="hidden" name="url" value="<?php echo $row['url']; ?>">
                        <input type="hidden" name="imagen" value="<?php echo $row['imagen']; ?>">
                        <button type="submit" name="editando" class="btn btn-warning btn-sm">Editar</button>
                    </form>
                    <a href="?delete=<?php echo $row['id_proyecto']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
                </td>
            </tr>
            <!-- Mostrar formulario edición -->
            <?php if (isset($_POST['editando']) && $_POST['id_proyecto'] == $row['id_proyecto']): ?>
            <tr>
                <td colspan="4">
                    <form method="POST" class="row g-3">
                        <input type="hidden" name="id_proyecto" value="<?php echo $row['id_proyecto']; ?>">
                        <div class="col-md-3">
                            <input type="text" name="titulo" class="form-control" value="<?php echo $row['titulo']; ?>">
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="categoria" class="form-control" value="<?php echo $row['categoria']; ?>">
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="url" class="form-control" value="<?php echo $row['url']; ?>">
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="imagen" class="form-control" value="<?php echo $row['imagen']; ?>">
                        </div>
                        <div class="col-md-12">
                            <textarea name="descripcion" class="form-control"><?php echo $row['descripcion']; ?></textarea>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" name="editar" class="btn btn-primary">Guardar</button>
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
