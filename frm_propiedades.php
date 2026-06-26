<?php
include("setup/config.php");
include("setup/auth.php");

requerirLogin();
asegurar_esquema_roles();

$currentUserId = idUsuarioActual();
$currentRole   = rolActual();

if(isset($_GET['id'])){
    $sql    = "SELECT * FROM propiedades WHERE idprop=".intval($_GET['id']);
    $result = mysqli_query(conectar(), $sql);
    $datosprop = mysqli_fetch_array($result);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Propiedades</title>
  <link rel="stylesheet" href="css/mistyle.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="js/sweetalert2.all.min.js"></script>
  <style>
    .campo-casa      { display:none; }
    .campo-depa      { display:none; }
    .campo-terreno   { display:none; }
    .campo-casa.visible, .campo-depa.visible, .campo-terreno.visible { display:flex; }
  </style>
</head>
<body>

<div id="grillausuario">
  <div class="card">
    <div class="card-header">GESTIÓN DE PROPIEDADES</div>
    <div class="card-body">
      <div class="card shadow p-3">

        <form action="crud_propiedades.php" method="post" id="formprop" enctype="multipart/form-data">

          <!-- TÍTULO -->
          <div class="row mb-2">
            <div class="col-sm-3">Título <span class="text-danger">*</span></div>
            <div class="col-sm-6">
              <input class="form-control" name="frmtitulo" id="frmtitulo"
                     value="<?php if(isset($datosprop['titulo'])) echo htmlspecialchars($datosprop['titulo']); ?>"
                     placeholder="Ej: Casa 3 dormitorios sector centro">
            </div>
          </div>

          <!-- PRECIO Y TIPO -->
          <div class="row mb-2">
            <div class="col-sm-3">Precio ($) <span class="text-danger">*</span></div>
            <div class="col-sm-3">
              <input class="form-control" name="frmprecio" id="frmprecio" type="number" min="0"
                     value="<?php if(isset($datosprop['precio'])) echo $datosprop['precio']; ?>"
                     placeholder="Ej: 80000000">
            </div>
            <div class="col-sm-3">Tipo <span class="text-danger">*</span></div>
            <div class="col-sm-3">
              <select name="frmtipo" id="frmtipo" class="form-control" onchange="actualizarCamposTipo()">
                <option value="">-- Seleccionar --</option>
                <option value="Casa"          <?php if(isset($datosprop['tipo']) && $datosprop['tipo']==='Casa')          echo 'selected';?>>Casa</option>
                <option value="Departamento"  <?php if(isset($datosprop['tipo']) && $datosprop['tipo']==='Departamento')  echo 'selected';?>>Departamento</option>
                <option value="Terreno"       <?php if(isset($datosprop['tipo']) && $datosprop['tipo']==='Terreno')       echo 'selected';?>>Terreno</option>
              </select>
            </div>
          </div>

          <!-- COMUNA Y SECTOR -->
          <div class="row mb-2">
            <div class="col-sm-3">Comuna <span class="text-danger">*</span></div>
            <div class="col-sm-3">
              <input class="form-control" name="frmcomuna" id="frmcomuna"
                     value="<?php if(isset($datosprop['comuna'])) echo htmlspecialchars($datosprop['comuna']); ?>"
                     placeholder="Ej: La Serena">
            </div>
            <div class="col-sm-3">Sector</div>
            <div class="col-sm-3">
              <input class="form-control" name="frmsector" id="frmsector"
                     value="<?php if(isset($datosprop['sector'])) echo htmlspecialchars($datosprop['sector']); ?>"
                     placeholder="Ej: Centro, Peñuelas">
            </div>
          </div>

          <!-- CAMPOS SOLO CASA -->
          <div class="row mb-2 campo-casa campo-depa" id="bloque-dormitorios">
            <div class="col-sm-3">Dormitorios</div>
            <div class="col-sm-3">
              <input class="form-control" name="frmdormitorios" id="frmdormitorios" type="number" min="0"
                     value="<?php if(isset($datosprop['dormitorios'])) echo $datosprop['dormitorios']; ?>">
            </div>
            <div class="col-sm-3">Baños <span class="text-danger">*</span></div>
            <div class="col-sm-3">
              <input class="form-control" name="frmbanios" id="frmbanios" type="number" min="0"
                     value="<?php if(isset($datosprop['banios'])) echo $datosprop['banios']; ?>">
            </div>
          </div>

          <div class="row mb-2 campo-casa campo-depa campo-terreno" id="bloque-superficies">
            <div class="col-sm-3">
              <span id="label-sup-terreno">Superficie terreno (m²)</span>
            </div>
            <div class="col-sm-3">
              <input class="form-control" name="frmsupterreno" id="frmsupterreno" type="number" min="0" step="0.01"
                     value="<?php if(isset($datosprop['sup_terreno'])) echo $datosprop['sup_terreno']; ?>">
            </div>
            <div class="col-sm-3 campo-casa campo-depa" id="label-sup-const-wrap">Superficie construida (m²)</div>
            <div class="col-sm-3 campo-casa campo-depa" id="input-sup-const-wrap">
              <input class="form-control" name="frmsupconst" id="frmsupconst" type="number" min="0" step="0.01"
                     value="<?php if(isset($datosprop['sup_construida'])) echo $datosprop['sup_construida']; ?>">
            </div>
          </div>

          <div class="row mb-2 campo-casa" id="bloque-estac">
            <div class="col-sm-3">Estacionamientos</div>
            <div class="col-sm-3">
              <input class="form-control" name="frmestacionamientos" id="frmestacionamientos" type="number" min="0"
                     value="<?php if(isset($datosprop['estacionamientos'])) echo $datosprop['estacionamientos']; ?>">
            </div>
          </div>

          <!-- DESCRIPCIÓN -->
          <div class="row mb-2">
            <div class="col-sm-3">Descripción</div>
            <div class="col-sm-9">
              <textarea class="form-control" name="frmdescripcion" id="frmdescripcion" rows="3"
                        placeholder="Describe la propiedad..."><?php if(isset($datosprop['descripcion'])) echo htmlspecialchars($datosprop['descripcion']); ?></textarea>
            </div>
          </div>

          <!-- ESTADO Y PROPIETARIO -->
          <div class="row mb-2">
            <div class="col-sm-3">Estado</div>
            <div class="col-sm-3">
              <select name="frmestado" class="form-control">
                <option value="1" <?php if(isset($datosprop['estado']) && $datosprop['estado']=='1') echo 'selected';?>>Activo</option>
                <option value="0" <?php if(isset($datosprop['estado']) && $datosprop['estado']=='0') echo 'selected';?>>Inactivo</option>
              </select>
            </div>
            <div class="col-sm-3">Propietario</div>
            <div class="col-sm-3">
              <?php if($currentRole == ROL_ADMIN || $currentRole == ROL_GESTOR): ?>
                <select name="frmidpropietario" class="form-control">
                  <?php
                    $rProp = mysqli_query(conectar(), "SELECT u.id, u.nombre FROM usuarios u WHERE u.idtipo=3 OR u.idtipo=1");
                    while($u = mysqli_fetch_array($rProp)):
                  ?>
                    <option value="<?php echo $u['id'];?>"
                      <?php if(isset($datosprop['idpropietario']) && $datosprop['idpropietario']==$u['id']) echo 'selected';?>>
                      <?php echo htmlspecialchars($u['nombre']);?>
                    </option>
                  <?php endwhile; ?>
                </select>
              <?php else: ?>
                <input type="hidden" name="frmidpropietario" value="<?php echo $currentUserId;?>">
                <input class="form-control" disabled value="Mi cuenta">
              <?php endif; ?>
            </div>
          </div>

          <!-- FOTO PRINCIPAL -->
          <div class="row mb-2">
            <div class="col-sm-3">
              Fotografía principal
              <small class="d-block text-muted">(JPG, JPEG, PNG, WEBP)</small>
            </div>
            <div class="col-sm-6">
              <input class="form-control" type="file" name="foto_principal" id="foto_principal"
                     accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            </div>
            <?php if(isset($datosprop['idprop'])):
              $sqlf   = "SELECT * FROM fotospropiedades WHERE principal=1 AND idprop=".$datosprop['idprop'];
              $resultf= mysqli_query(conectar(),$sqlf);
              $datosf = mysqli_fetch_array($resultf);
              if($datosf && $datosf['nombrefoto']):
            ?>
            <div class="col-sm-3">
              <img src="img/<?php echo htmlspecialchars($datosf['nombrefoto']); ?>"
                   class="img-thumbnail" style="max-height:80px;" alt="Foto actual">
              <small class="d-block text-muted">Foto actual</small>
            </div>
            <?php endif; endif; ?>
          </div>

          <!-- BOTONES -->
          <div class="row mb-2">
            <div class="col-sm-12">
              <input type="hidden" name="accion" id="accion" value="guardar">
              <input type="hidden" name="idoc"   value="<?php if(isset($datosprop['idprop'])) echo $datosprop['idprop']; ?>">
              <?php if(!isset($datosprop)): ?>
                <button type="button" class="btn btn-primary" onclick="validarPropiedad('guardar')">Guardar Propiedad</button>
              <?php else: ?>
                <button type="button" class="btn btn-success" onclick="validarPropiedad('modificar')">Modificar</button>
                <a href="frm_propiedades.php" class="btn btn-secondary">Cancelar</a>
              <?php endif; ?>
              <a href="dashboard.php" class="btn btn-outline-secondary ms-2">Volver al dashboard</a>
            </div>
          </div>
        </form>

        <!-- TABLA DE PROPIEDADES -->
        <div class="table-wrap" style="margin-top:16px;overflow-x:auto;">
          <table class="table table-hover mt-3" style="font-size:1rem;min-width:850px;">
            <thead>
              <tr>
                <th>#</th><th>FOTO</th><th>TITULO</th><th>TIPO</th>
                <th>COMUNA</th><th>PRECIO</th><th>ESTADO</th><th>Acciones</th>
              </tr>
            </thead>
            <tbody>
            <?php
              if($currentRole == ROL_ADMIN || $currentRole == ROL_GESTOR){
                $sql = "SELECT * FROM propiedades ORDER BY idprop DESC";
              } else {
                $sql = "SELECT * FROM propiedades WHERE idpropietario=".intval($currentUserId)." ORDER BY idprop DESC";
              }
              $result = mysqli_query(conectar(), $sql);
              while($datos = mysqli_fetch_array($result)):
                $sqlf   = "SELECT * FROM fotospropiedades WHERE principal=1 AND idprop=".$datos['idprop'];
                $resultf= mysqli_query(conectar(),$sqlf);
                $datosf = mysqli_fetch_array($resultf);
                $fotoSrc= ($datosf && $datosf['nombrefoto']) ? 'img/'.htmlspecialchars($datosf['nombrefoto']) : 'img/void.jpg';
            ?>
              <tr>
                <td><?php echo $datos['idprop'];?></td>
                <td><img src="<?php echo $fotoSrc;?>" width="56" style="border-radius:6px;object-fit:cover;height:40px;"></td>
                <td><?php echo htmlspecialchars($datos['titulo']);?></td>
                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($datos['tipo']??'');?></span></td>
                <td><?php echo htmlspecialchars($datos['comuna']??'');?></td>
                <td><?php
                  $p=$datos['precio']??'';
                  echo is_numeric($p)?'$'.number_format((float)$p,0,',','.'):htmlspecialchars($p);
                ?></td>
                <td>
                  <?php if($datos['estado']==1): ?>
                    <span class="badge bg-success">Activo</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Inactivo</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="frm_galeria.php?idprop=<?php echo $datos['idprop'];?>" class="btn btn-sm btn-outline-info py-0">📷 Fotos</a>
                  <?php
                    $canManage = ($currentRole==ROL_ADMIN||$currentRole==ROL_GESTOR) ||
                                 ($currentRole==ROL_PROPIETARIO && isset($datos['idpropietario']) && $datos['idpropietario']==$currentUserId);
                    if($canManage):
                  ?>
                    <a href="frm_propiedades.php?id=<?php echo $datos['idprop'];?>" class="btn btn-sm btn-outline-warning py-0">✏️ Editar</a>
                    <a href="crud_propiedades.php?idd=<?php echo $datos['idprop'];?>"
                       class="btn btn-sm btn-outline-danger py-0"
                       onclick="return confirm('¿Eliminar esta propiedad?')">🗑 Eliminar</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<script>
// ============================================================
// Mostrar/ocultar campos según tipo de propiedad
// ============================================================
function actualizarCamposTipo() {
  var tipo = document.getElementById('frmtipo').value;
  var esCasa  = tipo === 'Casa';
  var esDep   = tipo === 'Departamento';
  var esTerre = tipo === 'Terreno';

  toggle('bloque-dormitorios', esCasa || esDep);
  toggle('bloque-superficies', esCasa || esDep || esTerre);
  toggle('bloque-estac',       esCasa);
  toggle('label-sup-const-wrap', esCasa || esDep);
  toggle('input-sup-const-wrap', esCasa || esDep);

  var labelTerre = document.getElementById('label-sup-terreno');
  if(labelTerre) labelTerre.textContent = esTerre ? 'Superficie (m²)' : 'Superficie terreno (m²)';
}
function toggle(id, show) {
  var el = document.getElementById(id);
  if(!el) return;
  el.style.display = show ? '' : 'none';
}
// Inicializar al cargar la página (modo edición)
actualizarCamposTipo();

// ============================================================
// Validación con SweetAlert2
// ============================================================
function validarPropiedad(accion) {
  var titulo  = document.getElementById('frmtitulo').value.trim();
  var precio  = document.getElementById('frmprecio').value.trim();
  var tipo    = document.getElementById('frmtipo').value;
  var comuna  = document.getElementById('frmcomuna').value.trim();

  if (titulo === '') {
    Swal.fire({ icon:'warning', title:'Campo requerido', text:'Debe ingresar un título para la propiedad.' });
    return false;
  }
  if (titulo.length < 5) {
    Swal.fire({ icon:'warning', title:'Título muy corto', text:'El título debe tener al menos 5 caracteres.' });
    return false;
  }
  if (tipo === '') {
    Swal.fire({ icon:'warning', title:'Tipo de propiedad', text:'Debe seleccionar un tipo: Casa, Departamento o Terreno.' });
    return false;
  }
  if (precio === '' || isNaN(precio) || parseFloat(precio) <= 0) {
    Swal.fire({ icon:'error', title:'Precio inválido', text:'El precio debe ser un número mayor a 0.' });
    return false;
  }
  if (comuna === '') {
    Swal.fire({ icon:'warning', title:'Comuna requerida', text:'Debe ingresar la comuna de la propiedad.' });
    return false;
  }

  // Validaciones específicas por tipo
  

  // Validar foto si se seleccionó
  var fileInput = document.getElementById('foto_principal');
  if (fileInput && fileInput.files.length > 0) {
    var file    = fileInput.files[0];
    var allowed = ['image/jpeg','image/png','image/webp'];
    var allowedExt = ['jpg','jpeg','png','webp'];
    var ext = file.name.split('.').pop().toLowerCase();
    if (allowed.indexOf(file.type) === -1 || allowedExt.indexOf(ext) === -1) {
      Swal.fire({ icon:'error', title:'Formato inválido', text:'Solo se permiten imágenes JPG, JPEG, PNG o WEBP.' });
      return false;
    }
    var maxSize = 10 * 1024 * 1024;
    if (file.size > maxSize) {
      Swal.fire({ icon:'error', title:'Archivo muy grande', text:'La imagen no puede superar los 10 MB.' });
      return false;
    }
  }

  document.getElementById('accion').value = accion;
  document.getElementById('formprop').submit();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</html>
