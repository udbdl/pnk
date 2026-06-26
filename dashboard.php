<?php

include("setup/config.php");
include("setup/auth.php");

requerirLogin();
asegurar_esquema_roles();

$rol = rolActual();
$nombreRol = [
    ROL_ADMIN => 'Administrador',
    ROL_GESTOR => 'Gestor',
    ROL_PROPIETARIO => 'Propietario',
][$rol] ?? 'Propietario';

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Pro</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f4f6f9;
    }
    .sidebar {
      height: 100vh;
      background: #212529;
      color: white;
    }
    .sidebar a {
      color: #adb5bd;
      text-decoration: none;
      display: block;
      padding: 10px;
    }
    .sidebar a:hover {
      background: #343a40;
      color: white;
    }
    .card {
      border: none;
      border-radius: 12px;
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
  <a class="navbar-brand" href="#">Mi Dashboard</a>

  <div class="ms-auto d-flex align-items-center">
    <i class="bi bi-person-circle text-white fs-4 me-3"></i>
    <span class="text-white me-2"><?php echo htmlspecialchars($_SESSION['email']);?></span>
    <span class="badge bg-info text-dark me-3"><?php echo $nombreRol;?></span>
    <a href="cerrar.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR: el menú cambia según el rol -->
    <div class="col-md-2 sidebar p-3">
      <h5 class="text-white">Menú</h5>
      <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

      <?php if (esAdministrador()) { ?>
        <a href="frm_usuarios.php"><i class="bi bi-people"></i> Usuarios y roles</a>
      <?php } ?>

      <a href="frm_propiedades.php"><i class="bi bi-houses"></i>
        <?php echo esPropietario() ? 'Mis propiedades' : 'Propiedades'; ?>
      </a>
    </div>

    <!-- CONTENIDO -->
    <div class="col-md-10 p-4">

      <!-- CARDS -->
      <div class="row mb-4">
        <?php
          $con = conectar();

          if (puedeVerTodasLasPropiedades()) {
              $totalProp = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) AS c FROM propiedades"))['c'] ?? 0;
          } else {
              $totalProp = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) AS c FROM propiedades WHERE idpropietario=".idUsuarioActual()))['c'] ?? 0;
          }
        ?>
        <div class="col-md-4">
          <div class="card shadow p-3">
            <h6><?php echo esPropietario() ? 'Mis propiedades' : 'Propiedades registradas'; ?></h6>
            <h3><?php echo $totalProp; ?></h3>
          </div>
        </div>

        <?php if (esAdministrador()) {
          $totalUsuarios = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) AS c FROM usuarios"))['c'] ?? 0;
        ?>
        <div class="col-md-4">
          <div class="card shadow p-3">
            <h6>Usuarios totales</h6>
            <h3><?php echo $totalUsuarios; ?></h3>
          </div>
        </div>
        <?php } ?>
      </div>

      <?php if (esAdministrador()) { ?>
      <!-- TABLA: solo el administrador ve la lista de usuarios desde el dashboard -->
      <div class="card shadow p-3">
        <h5>Últimos registros de usuarios</h5>
        <table class="table table-hover mt-3">
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre</th>
              <th>Email</th>
              <th>Rol</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
          <?php

            $sql="select u.*, t.nombre as rolnombre from usuarios u left join tipousuario t on t.idtipo=u.idtipo";
            $result=mysqli_query(conectar(),$sql);
            while($datos=mysqli_fetch_array($result))
            {
          ?>
            <tr>
              <td><?php echo $datos['id'];?></td>
              <td><?php echo $datos['nombre'];?></td>
              <td><?php echo $datos['email'];?></td>
              <td><?php echo $datos['rolnombre'] ?? 'propietario';?></td>
              <td>
              <?php
                  if($datos['estado']==1)
                  {
                    ?>
                    <span class="badge bg-success">Activo</span>
                  <?php
                  }else{
                  ?>
                    <span class="badge bg-danger">Inactivo</span>
                  <?php
                  }
              ?>
              </td>
            </tr>
          <?php
            }
            ?>
          </tbody>
        </table>
      </div>
      <?php } else { ?>
      <div class="card shadow p-3">
        <h5>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre'] ?? $_SESSION['email']);?></h5>
        <p class="text-muted mb-0">
          <?php if (esGestor()) { ?>
            Desde aquí puedes gestionar las propiedades de todos los propietarios.
          <?php } else { ?>
            Desde aquí puedes administrar tus propias propiedades y sus fotografías.
          <?php } ?>
        </p>
      </div>
      <?php } ?>

    </div>
  </div>
</div>

</body>
</html>
