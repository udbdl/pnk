<?php

include("setup/config.php");
include("setup/auth.php");

// Solo el administrador gestiona usuarios (crear gestores, propietarios, etc.)
requerirRol([ROL_ADMIN]);

asegurar_esquema_roles();

function redirect()
{
    header("Location: frm_usuarios.php");
    exit;
}

function safe($con, $field)
{
    return mysqli_real_escape_string($con, trim($_POST[$field] ?? ''));
}

function idtipoValido($idtipo)
{
    return in_array(intval($idtipo), [ROL_ADMIN, ROL_GESTOR, ROL_PROPIETARIO]);
}

// Eliminar usuario (idd viene por GET desde el botón de la grilla)
if (isset($_GET['idd'])) {
    $con = conectar();
    $id = intval($_GET['idd']);
    mysqli_query($con, "DELETE FROM `usuarios` WHERE `id` = $id");
    redirect();
}

$accion = $_POST['accion'] ?? '';

switch ($accion) {
    case 'guardar':
        ingresar();
        break;
    case 'modificar':
        modificar();
        break;
    case 'eliminar':
        eliminar();
        break;
    case 'cancelar':
    default:
        redirect();
}

function ingresar()
{
    $con = conectar();

    $rut     = safe($con, 'frmrut');
    $nombre  = safe($con, 'frmnombres');
    $email   = safe($con, 'frmemail');
    $clave   = safe($con, 'frmclave2');
    $estado  = safe($con, 'frmestado');
    $idtipo  = intval($_POST['frmrole'] ?? ROL_PROPIETARIO);

    if (!idtipoValido($idtipo)) {
        $idtipo = ROL_PROPIETARIO;
    }

    $fotografia = '';
    if (isset($_FILES['frmarchivo']) && !empty($_FILES['frmarchivo']['name']) && $_FILES['frmarchivo']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = basename($_FILES['frmarchivo']['name']);
        $target = __DIR__ . '/img/' . $nombre_archivo;
        if (move_uploaded_file($_FILES['frmarchivo']['tmp_name'], $target)) {
            $fotografia = mysqli_real_escape_string($con, $nombre_archivo);
        }
    }

    $sql = "INSERT INTO `usuarios` (`rut`, `nombre`, `email`, `clave`, `estado`, `fotografia`, `idtipo`) VALUES ('" .
        $rut . "', '" . $nombre . "', '" . $email . "', '" . $clave . "', '" . $estado . "', '" . $fotografia . "', " . $idtipo . ")";

    mysqli_query($con, $sql);
    redirect();
}

function modificar()
{
    $con = conectar();

    $id      = intval($_POST['idoc'] ?? 0);
    $rut     = safe($con, 'frmrut');
    $nombre  = safe($con, 'frmnombres');
    $email   = safe($con, 'frmemail');
    $estado  = safe($con, 'frmestado');
    $idtipo  = intval($_POST['frmrole'] ?? ROL_PROPIETARIO);
    $clave1  = safe($con, 'frmclave1');

    if (!idtipoValido($idtipo)) {
        $idtipo = ROL_PROPIETARIO;
    }

    $sets = [];
    $sets[] = "`rut` = '$rut'";
    $sets[] = "`nombre` = '$nombre'";
    $sets[] = "`email` = '$email'";
    $sets[] = "`estado` = '$estado'";
    $sets[] = "`idtipo` = " . $idtipo;

    // Solo se actualiza la contraseña si el admin escribió una nueva
    if ($clave1 !== '') {
        $sets[] = "`clave` = '$clave1'";
    }

    // Solo se actualiza la foto si se subió un archivo nuevo
    if (isset($_FILES['frmarchivo']) && !empty($_FILES['frmarchivo']['name']) && $_FILES['frmarchivo']['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = basename($_FILES['frmarchivo']['name']);
        $target = __DIR__ . '/img/' . $nombre_archivo;
        if (move_uploaded_file($_FILES['frmarchivo']['tmp_name'], $target)) {
            $fotografia = mysqli_real_escape_string($con, $nombre_archivo);
            $sets[] = "`fotografia` = '$fotografia'";
        }
    }

    $sql = "UPDATE `usuarios` SET " . implode(', ', $sets) . " WHERE `usuarios`.`id` = " . $id;
    mysqli_query($con, $sql);
    redirect();
}

function eliminar()
{
    $con = conectar();
    $id = intval($_POST['idoc'] ?? 0);
    mysqli_query($con, "DELETE FROM `usuarios` WHERE `id` = $id");
    redirect();
}

?>
