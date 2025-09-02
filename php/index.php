<?php include 'header.php'; ?>
<?php include 'conector.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda - Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">  
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Bienvenido</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="productos.php">Productos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="reporte.php">Reportes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="Crud.php">Crud</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
    <div id="galeriaCarrusel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner rounded border shadow-sm">
            <div class="carousel-item active">
                <img src="../img/banner1.png" class="d-block w-100" alt="Imagen 1">
            </div>
            <div class="carousel-item">
                <img src="../img/banner2.png" class="d-block w-100" alt="Imagen 2">
            </div>
            <div class="carousel-item">
                <img src="../img/banner3.png" class="d-block w-100" alt="Imagen 3">
            </div>
        </div>


        <button class="carousel-control-prev" type="button" data-bs-target="#galeriaCarrusel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#galeriaCarrusel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
</div>
<div class="container">
    <div class="row">
        <?php
        $consulta = "SELECT * FROM productos";
        $resultado = mysqli_query($con, $consulta);

        while ($fila = mysqli_fetch_array($resultado)) {
            $nombre = strtolower($fila['nombre']);
            $imagen = "../img/" . $nombre . ".jpg";
        ?>
            <div class="col-md-4 mb-4">
                <div class="card producto h-100 shadow">
                    <img src="<?php echo $imagen; ?>" class="card-img-top" alt="<?php echo $fila['nombre']; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $fila['nombre']; ?></h5>
                        <p class="card-text"><?php echo $fila['descripcion']; ?></p>
                    </div>
                    <div class="card-footer text-end">
                        <span class="fw-bold text-success">S/ <?php echo $fila['precio']; ?></span>
                    </div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include 'pie.php'; ?>

