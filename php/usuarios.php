<?php session_start(); include 'conector.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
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
          <a class="nav-link" href="Usuarios.php">Usuarios</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="registro.php">Registro</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Inicio de Sesión</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <input type="email" class="form-control" name="correo" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" class="form-control" name="contraseña" required>
                </div>
                <button type="submit" class="btn btn-success" name="ingresar">Ingresar</button>
            </form>

            <?php
            if (isset($_POST['ingresar'])) {
                $correo = $_POST['correo'];
                $contraseña = $_POST['contraseña'];

                $sql = "SELECT * FROM usuarios WHERE correo = '$correo'";
                $res = mysqli_query($con, $sql);

                if ($fila = mysqli_fetch_assoc($res)) {
                    if (password_verify($contraseña, $fila['contraseña'])) {
                        $_SESSION['nombre'] = $fila['nombre'];
                        $_SESSION['rol'] = $fila['rol'];

                        // Redirigir según el rol
                        if ($fila['rol'] == 'administrador') {
                            header('Location: admin.php');
                        } else {
                            header('Location: cliente.php');
                        }
                        exit();
                    } else {
                        echo "<div class='alert alert-danger mt-3'>Contraseña incorrecta.</div>";
                    }
                } else {
                    echo "<div class='alert alert-warning mt-3'>Correo no registrado.</div>";
                }
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>
