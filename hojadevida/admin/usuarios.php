<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = 1;
    $nombre = $_POST['nombre'];
    $profesion = $_POST['profesion'];
    $acerca_de = $_POST['acerca_de'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];

    $sql = "UPDATE usuario SET nombre=?, profesion=?, acerca_de=?, email=?, telefono=? WHERE id_usuario=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $nombre, $profesion, $acerca_de, $email, $telefono, $id);
    $stmt->execute();
    $mensaje = "Datos actualizados correctamente.";
}

// obtener datos del usuario
$sql = "SELECT * FROM usuario LIMIT 1";
$user = $conn->query($sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h1>Editar Usuario</h1>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $user['nombre']; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Profesión</label>
            <input type="text" name="profesion" class="form-control" value="<?php echo $user['profesion']; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Acerca de mí</label>
            <textarea name="acerca_de" class="form-control"><?php echo $user['acerca_de']; ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?php echo $user['telefono']; ?>">
        </div>
        <button type="submit" class="btn btn-primary">Guardar cambios</button>
        <a href="dashboard.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
