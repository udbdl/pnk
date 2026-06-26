<?php
include("setup/config.php");
include("setup/auth.php");

requerirLogin();
asegurar_esquema_roles();

$con = conectar();
$idprop = isset($_GET['idprop']) ? intval($_GET['idprop']) : 0;

function redirectGaleria($idprop) {
    header("Location: frm_galeria.php?idprop=" . $idprop);
    exit;
}

// Verificar permisos sobre la propiedad
$resProp = mysqli_query($con, "SELECT idpropietario FROM propiedades WHERE idprop=$idprop");
$prop = mysqli_fetch_assoc($resProp);
if (!$prop) {
    header("Location: frm_propiedades.php"); exit;
}
$canManage = puedeVerTodasLasPropiedades() ||
             intval($prop['idpropietario']) === idUsuarioActual();
if (!$canManage) {
    header("Location: frm_propiedades.php"); exit;
}

// Cambiar estado (activar/desactivar)
if (isset($_GET['estado'])) {
    $estado  = intval($_GET['estado']) ? 1 : 0;
    $idfoto  = intval($_GET['idfoto'] ?? 0);
    mysqli_query($con, "UPDATE fotospropiedades SET estado=$estado WHERE idfoto=$idfoto AND idprop=$idprop");
    redirectGaleria($idprop);
}

// Marcar como principal
if (isset($_GET['principal'])) {
    $idfoto = intval($_GET['idfoto'] ?? 0);
    mysqli_query($con, "UPDATE fotospropiedades SET principal=0 WHERE idprop=$idprop");
    mysqli_query($con, "UPDATE fotospropiedades SET principal=1, estado=1 WHERE idfoto=$idfoto AND idprop=$idprop");
    redirectGaleria($idprop);
}

// Eliminar foto
if (isset($_GET['eliminar'])) {
    $idfoto = intval($_GET['idfoto'] ?? 0);
    // Obtener nombre de archivo para borrarlo del disco
    $resFoto = mysqli_query($con, "SELECT nombrefoto, principal FROM fotospropiedades WHERE idfoto=$idfoto AND idprop=$idprop");
    $fila = mysqli_fetch_assoc($resFoto);
    if ($fila) {
        $archivo = __DIR__ . '/img/' . $fila['nombrefoto'];
        // Solo borrar del disco archivos generados por el sistema (prefijo prop_)
        if (str_starts_with($fila['nombrefoto'], 'prop_') && file_exists($archivo)) {
            unlink($archivo);
        }
        mysqli_query($con, "DELETE FROM fotospropiedades WHERE idfoto=$idfoto AND idprop=$idprop");
        // Si era principal, asignar la primera restante como principal
        if ($fila['principal'] == 1) {
            $resPrimera = mysqli_query($con, "SELECT idfoto FROM fotospropiedades WHERE idprop=$idprop ORDER BY idfoto ASC LIMIT 1");
            $primera = mysqli_fetch_assoc($resPrimera);
            if ($primera) {
                mysqli_query($con, "UPDATE fotospropiedades SET principal=1 WHERE idfoto=".$primera['idfoto']);
            }
        }
    }
    redirectGaleria($idprop);
}

redirectGaleria($idprop);
?>
