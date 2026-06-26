<?php
include("setup/config.php");
include("setup/auth.php");

requerirLogin();
asegurar_esquema_roles();

function redirect() {
    header("Location: frm_propiedades.php");
    exit;
}

$con = conectar();

// Asegurar que existen las columnas nuevas en la tabla propiedades
$nuevasCols = [
    'comuna'           => "ALTER TABLE propiedades ADD `comuna` VARCHAR(80) NULL",
    'sector'           => "ALTER TABLE propiedades ADD `sector` VARCHAR(80) NULL",
    'dormitorios'      => "ALTER TABLE propiedades ADD `dormitorios` INT NULL",
    'banios'           => "ALTER TABLE propiedades ADD `banios` INT NULL",
    'sup_terreno'      => "ALTER TABLE propiedades ADD `sup_terreno` DECIMAL(10,2) NULL",
    'sup_construida'   => "ALTER TABLE propiedades ADD `sup_construida` DECIMAL(10,2) NULL",
    'estacionamientos' => "ALTER TABLE propiedades ADD `estacionamientos` INT NULL",
];
foreach ($nuevasCols as $col => $ddl) {
    $r = mysqli_query($con, "SHOW COLUMNS FROM propiedades LIKE '$col'");
    if (mysqli_num_rows($r) == 0) mysqli_query($con, $ddl);
}

function column_exists($con, $table, $col) {
    $res = mysqli_query($con, "SHOW COLUMNS FROM $table LIKE '".mysqli_real_escape_string($con,$col)."'");
    return mysqli_num_rows($res) > 0;
}

function puedeGestionarPropiedad($con, $id) {
    if (puedeVerTodasLasPropiedades()) return true;
    $res = mysqli_query($con, "SELECT idpropietario FROM propiedades WHERE idprop=".intval($id));
    $row = mysqli_fetch_array($res);
    return $row && intval($row['idpropietario']) === idUsuarioActual();
}

function procesarFotoPrincipal($con, $idprop) {
    if (!isset($_FILES['foto_principal']) || $_FILES['foto_principal']['error'] !== UPLOAD_ERR_OK) return;
    $file     = $_FILES['foto_principal'];
    $origName = $file['name'] ?? '';
    $tmpName  = $file['tmp_name'];
    $size     = (int)($file['size'] ?? 0);
    $maxSize  = 10 * 1024 * 1024;
    if ($origName === '' || $size <= 0 || $size > $maxSize) return;
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','webp'])) return;
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeReal = finfo_file($finfo, $tmpName);
    finfo_close($finfo);
    if (!in_array($mimeReal, ['image/jpeg','image/png','image/webp'])) return;
    $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'img';
    if (!is_dir($uploadDir)) return;
    $newName  = 'prop_' . $idprop . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;
    if (!move_uploaded_file($tmpName, $destPath)) return;
    mysqli_query($con, "UPDATE fotospropiedades SET principal=0 WHERE idprop=".intval($idprop));
    mysqli_query($con, "INSERT INTO fotospropiedades (idprop,nombrefoto,principal,estado) VALUES (".intval($idprop).",'".mysqli_real_escape_string($con,$newName)."',1,1)");
}

function recogerCampos($con) {
    $tipo = mysqli_real_escape_string($con, $_POST['frmtipo'] ?? '');
    $campos = [
        'titulo'       => mysqli_real_escape_string($con, $_POST['frmtitulo']    ?? ''),
        'precio'       => mysqli_real_escape_string($con, $_POST['frmprecio']    ?? ''),
        'tipo'         => $tipo,
        'estado'       => mysqli_real_escape_string($con, $_POST['frmestado']    ?? '1'),
        'descripcion'  => mysqli_real_escape_string($con, $_POST['frmdescripcion'] ?? ''),
        'comuna'       => mysqli_real_escape_string($con, $_POST['frmcomuna']    ?? ''),
        'sector'       => mysqli_real_escape_string($con, $_POST['frmsector']    ?? ''),
        'dormitorios'  => (in_array($tipo,['Casa','Departamento']) && isset($_POST['frmdormitorios']) && $_POST['frmdormitorios']!=='') ? intval($_POST['frmdormitorios']) : null,
        'banios'       => (in_array($tipo,['Casa','Departamento']) && isset($_POST['frmbanios'])      && $_POST['frmbanios']!=='')      ? intval($_POST['frmbanios'])      : null,
        'sup_terreno'  => (isset($_POST['frmsupterreno'])      && $_POST['frmsupterreno']!=='')      ? floatval($_POST['frmsupterreno'])      : null,
        'sup_construida'=> (in_array($tipo,['Casa','Departamento']) && isset($_POST['frmsupconst']) && $_POST['frmsupconst']!=='') ? floatval($_POST['frmsupconst']) : null,
        'estacionamientos' => ($tipo==='Casa' && isset($_POST['frmestacionamientos']) && $_POST['frmestacionamientos']!=='') ? intval($_POST['frmestacionamientos']) : null,
    ];
    return $campos;
}

// ELIMINAR
if (isset($_GET['idd'])) {
    $id = intval($_GET['idd']);
    if (!puedeGestionarPropiedad($con, $id)) redirect();
    mysqli_query($con, "DELETE FROM propiedades WHERE idprop=$id");
    redirect();
}

$accion = $_POST['accion'] ?? '';

if ($accion === 'guardar') {
    $campos = recogerCampos($con);
    $idpropietario = intval($_POST['frmidpropietario'] ?? (idUsuarioActual()));
    if (!puedeVerTodasLasPropiedades()) $idpropietario = idUsuarioActual();

    $cols = []; $vals = [];
    foreach ($campos as $col => $val) {
        if (!column_exists($con, 'propiedades', $col)) continue;
        $cols[] = "`$col`";
        $vals[] = $val === null ? 'NULL' : "'".$val."'";
    }
    if (column_exists($con, 'propiedades', 'idpropietario')) {
        $cols[] = '`idpropietario`'; $vals[] = $idpropietario;
    }
    if (count($cols) > 0) {
        mysqli_query($con, "INSERT INTO propiedades (".implode(',',$cols).") VALUES (".implode(',',$vals).")");
        $newId = mysqli_insert_id($con);
        if ($newId > 0) procesarFotoPrincipal($con, $newId);
    }
    redirect();

} elseif ($accion === 'modificar') {
    $id = intval($_POST['idoc'] ?? 0);
    if (!puedeGestionarPropiedad($con, $id)) redirect();

    $campos = recogerCampos($con);
    $idpropietario = intval($_POST['frmidpropietario'] ?? (idUsuarioActual()));
    if (!puedeVerTodasLasPropiedades()) $idpropietario = idUsuarioActual();

    $sets = [];
    foreach ($campos as $col => $val) {
        if (!column_exists($con, 'propiedades', $col)) continue;
        $sets[] = "`$col`=".($val === null ? 'NULL' : "'".$val."'");
    }
    if (column_exists($con, 'propiedades', 'idpropietario')) {
        $sets[] = "`idpropietario`=$idpropietario";
    }
    if (count($sets) > 0) {
        mysqli_query($con, "UPDATE propiedades SET ".implode(',',$sets)." WHERE idprop=$id");
    }
    procesarFotoPrincipal($con, $id);
    redirect();

} else {
    redirect();
}
?>
