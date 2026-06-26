<?php
include("setup/config.php");

asegurar_esquema_roles();

$conexion = conectar();
$email = mysqli_real_escape_string($conexion, $_POST['frmusuario']);
$clave = mysqli_real_escape_string($conexion, $_POST['frmclave']);

// Traemos el usuario junto con el nombre de su rol (tipousuario)
$sql = "SELECT u.*, t.nombre AS rolnombre
        FROM usuarios u
        LEFT JOIN tipousuario t ON t.idtipo = u.idtipo
        WHERE u.email='" . $email . "'";
$result = mysqli_query($conexion, $sql);
$datos = mysqli_fetch_array($result);

if ($datos) {

    if ($datos['clave'] !== $clave) {
        echo '<script>alert("Contraseña incorrecta"); window.location = "index.php";</script>';
        exit;
    }

    if (isset($datos['estado']) && $datos['estado'] == 0) {
        echo '<script>alert("Tu usuario está inactivo, contacta al administrador"); window.location = "index.php";</script>';
        exit;
    }

    session_start();
    $_SESSION['email']     = $datos['email'];
    $_SESSION['id']        = $datos['id'];
    $_SESSION['nombre']    = $datos['nombre'];
    // idtipo: 1=administrador, 2=gestor, 3=propietario (ver tabla tipousuario)
    $_SESSION['idtipo']    = isset($datos['idtipo']) ? intval($datos['idtipo']) : 3;
    $_SESSION['rolnombre'] = $datos['rolnombre'] ?? 'propietario';

    header("Location:dashboard.php");
    exit;

} else {
    echo '<script>alert("Usuario no encontrado"); window.location = "index.php";</script>';
    exit;
}

?>
