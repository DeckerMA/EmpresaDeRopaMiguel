
<?php include 'conector.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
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
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Administración de Productos - Vega</h4>
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">ID (para buscar o editar)</label>
                    <input type="number" class="form-control" name="id">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" class="form-control" name="precio">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" class="form-control" name="descripcion">
                </div>

                <div class="col-12 text-center mt-3">
                    <button type="submit" name="btn" value="Insertar" class="btn btn-success me-2">Insertar</button>
                    <button type="submit" name="btn" value="Actualizar" class="btn btn-warning me-2">Actualizar</button>
                    <button type="submit" name="btn" value="Eliminar" class="btn btn-danger me-2">Eliminar</button>
                    <button type="submit" name="btn" value="Buscar" class="btn btn-info text-white me-2">Buscar</button>
                    <button type="submit" name="btn" value="MostrarTodo" class="btn btn-secondary">Mostrar Todo</button>
                </div>
            </form>
        </div>
    </div>

    <?php
    if (isset($_POST['btn'])) {
        $conexion = mysqli_connect("localhost", "root", "", "vega");

        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];

        switch ($_POST['btn']) {
            case 'Insertar':
                if (!empty($nombre) && !empty($descripcion) && !empty($precio)) {
                    $sql = "INSERT INTO productos (nombre, descripcion, precio) VALUES ('$nombre', '$descripcion', '$precio')";
                    mysqli_query($conexion, $sql);
                } else {
                    echo "<div class='alert alert-danger mt-3'>Todos los campos excepto ID son obligatorios para insertar.</div>";
                }
                break;

            case 'Actualizar':
                if (!empty($id)) {
                    $sql = "UPDATE productos SET nombre='$nombre', descripcion='$descripcion', precio='$precio' WHERE id=$id";
                    mysqli_query($conexion, $sql);
                }
                break;

            case 'Eliminar':
                if (!empty($id)) {
                    $sql = "DELETE FROM productos WHERE id=$id";
                    mysqli_query($conexion, $sql);
                }
                break;

            case 'Buscar':
                if (!empty($id)) {
                    $sql = "SELECT * FROM productos WHERE id=$id";
                    $res = mysqli_query($conexion, $sql);
                    if ($fila = mysqli_fetch_assoc($res)) {
                        echo "<div class='card mt-4'><div class='card-body'>";
                        echo "<h5>Producto encontrado:</h5>";
                        echo "<p><strong>ID:</strong> {$fila['id']}</p>";
                        echo "<p><strong>Nombre:</strong> {$fila['nombre']}</p>";
                        echo "<p><strong>Descripción:</strong> {$fila['descripcion']}</p>";
                        echo "<p><strong>Precio:</strong> S/ {$fila['precio']}</p>";
                        echo "</div></div>";
                    } else {
                        echo "<div class='alert alert-warning mt-3'>No se encontró ningún producto con ese ID.</div>";
                    }
                    exit();
                }
                break;
        }

        if ($_POST['btn'] == 'MostrarTodo' || $_POST['btn'] != 'Buscar') {
            $sql = "SELECT * FROM productos";
            $res = mysqli_query($conexion, $sql);
            echo "<div class='card mt-4'><div class='card-body'>";
            echo "<h5 class='mb-3'>Lista de productos:</h5>";
            echo "<table class='table table-bordered table-striped'>";
            echo "<thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Precio</th></tr></thead><tbody>";
            while ($fila = mysqli_fetch_assoc($res)) {
                echo "<tr>
                        <td>{$fila['id']}</td>
                        <td>{$fila['nombre']}</td>
                        <td>{$fila['descripcion']}</td>
                        <td>S/ {$fila['precio']}</td>
                      </tr>";
            }
            echo "</tbody></table>";
            echo "</div></div>";
        }
    }
    ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
