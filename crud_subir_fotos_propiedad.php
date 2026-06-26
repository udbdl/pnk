<?php
include("setup/config.php");
include("setup/auth.php");

requerirLogin();
asegurar_esquema_roles();

$con = conectar();

function redirect($url = 'frm_propiedades.php') {
  header("Location: $url");
  exit;
}

$idprop = isset($_POST['idprop']) ? intval($_POST['idprop']) : 0;
if ($idprop <= 0) {
  redirect('frm_propiedades.php');
}

// Validar permisos: admin/gestor pueden, propietario solo si es dueño
$currentUserId = idUsuarioActual();
$currentRole = rolActual();

$canManage = false;
if ($currentRole === 'administrador' || $currentRole === 'gestor') {
  $canManage = true;
} else {
  $res = mysqli_query($con, "SELECT idpropietario FROM propiedades WHERE idprop=" . $idprop);
  $row = mysqli_fetch_assoc($res);
  $canManage = $row && intval($row['idpropietario']) === intval($currentUserId);
}

if (!$canManage) {
  redirect('dashboard.php');
}

if (!isset($_FILES['fotos']) || !is_array($_FILES['fotos']['name'])) {
  redirect('frm_propiedades.php?id=' . $idprop);
}

$uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'img';
if (!is_dir($uploadDir)) {
  redirect('frm_propiedades.php?id=' . $idprop);
}

// Tamaño máximo 10MB por archivo (ajustable)
$maxSize = 10 * 1024 * 1024;

function safeExt($ext) {
  $ext = strtolower(trim($ext));
  return in_array($ext, ['jpg','jpeg','png','webp','gif']) ? $ext : '';
}

// ¿Ya hay principal?
$hasPrincipalRes = mysqli_query($con, "SELECT COUNT(*) AS c FROM fotospropiedades WHERE idprop=" . $idprop . " AND principal=1");
$hasPrincipalRow = mysqli_fetch_assoc($hasPrincipalRes);
$hasPrincipal = intval($hasPrincipalRow['c'] ?? 0) > 0;

$countInserted = 0;

for ($i = 0; $i < count($_FILES['fotos']['name']); $i++) {
  if (!isset($_FILES['fotos']['error'][$i]) || $_FILES['fotos']['error'][$i] !== UPLOAD_ERR_OK) {
    continue;
  }

  $originalName = $_FILES['fotos']['name'][$i] ?? '';
  if ($originalName === '') continue;

  $size = intval($_FILES['fotos']['size'][$i] ?? 0);
  if ($size <= 0 || $size > $maxSize) continue;

  $tmpName = $_FILES['fotos']['tmp_name'][$i];
  $ext = safeExt(pathinfo($originalName, PATHINFO_EXTENSION));
  if ($ext === '') continue;

  $newName = 'prop_' . $idprop . '_' . time() . '_' . $i . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
  $destPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;

  if (!move_uploaded_file($tmpName, $destPath)) {
    continue;
  }

  // principal: si no existe, la primera que insertemos será principal
  $principal = 0;
  if (!$hasPrincipal && $countInserted === 0) {
    $principal = 1;
    $hasPrincipal = true;
  }

  // estado: activa al inicio
  $estado = 1;

  $sqlInsert = "INSERT INTO fotospropiedades (idprop, nombrefoto, principal, estado)
                 VALUES (" . $idprop . ",'" . mysqli_real_escape_string($con, $newName) . "'," . $principal . "," . $estado . ")";
  mysqli_query($con, $sqlInsert);

  $countInserted++;

  // Si se marcó como principal, desactivar otros
  if ($principal === 1) {
    mysqli_query($con, "UPDATE fotospropiedades SET principal=0 WHERE idprop=" . $idprop . " AND idfoto<>LAST_INSERT_ID()");
  }
}

redirect('frm_propiedades.php');

