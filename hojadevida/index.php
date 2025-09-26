<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Hoja de Vida - Bilander FE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container my-5">

    <!-- PERFIL -->
    <div id="perfil" class="text-center mb-5"></div>

    <!-- HABILIDADES -->
    <section class="mb-5">
        <h2>Habilidades</h2>
        <div id="habilidades" class="row"></div>
    </section>

    <!-- PROYECTOS -->
    <section class="mb-5">
        <h2>Proyectos</h2>
        <div id="proyectos" class="row"></div>
    </section>

    <!-- BOTÓN ADMIN -->
    <div class="text-center">
        <a href="admin/dashboard.php" class="btn btn-dark">Administrar</a>
    </div>

</div>

<script>
// Obtener datos del usuario
fetch('endpoints/get_user.php')
  .then(res => res.json())
  .then(data => {
      if (!data.error) {
          document.getElementById('perfil').innerHTML = `
              <img src="img/${data.foto_perfil}" class="rounded-circle perfil" alt="Foto Perfil">
              <h1>${data.nombre}</h1>
              <h4 class="text-muted">${data.profesion}</h4>
              <p>${data.acerca_de}</p>
              <p>Email: ${data.email} | Tel: ${data.telefono}</p>
          `;
      }
  });

// Obtener habilidades
fetch('endpoints/get_habilidades.php')
  .then(res => res.json())
  .then(data => {
      let html = '';
      data.forEach(h => {
          html += `
            <div class="col-md-4">
              <div class="card mb-3 shadow-sm">
                <div class="card-body">
                  <h5 class="card-title">${h.nombre}</h5>
                  <p class="card-text">${h.descripcion}</p>
                </div>
              </div>
            </div>`;
      });
      document.getElementById('habilidades').innerHTML = html;
  });

// Obtener proyectos
fetch('endpoints/get_proyectos.php')
  .then(res => res.json())
  .then(data => {
      let html = '';
      data.forEach(p => {
          html += `
            <div class="col-md-4">
              <div class="card mb-3 shadow-sm">
                <img src="img/${p.imagen}" class="card-img-top" alt="Proyecto">
                <div class="card-body">
                  <h5 class="card-title">${p.titulo}</h5>
                  <p class="text-muted">${p.categoria}</p>
                  <p class="card-text">${p.descripcion}</p>
                  <a href="${p.url}" target="_blank" class="btn btn-primary btn-sm">Ver más</a>
                </div>
              </div>
            </div>`;
      });
      document.getElementById('proyectos').innerHTML = html;
  });
</script>

</body>
</html>
