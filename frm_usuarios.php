<?php
include("setup/config.php");
include("setup/auth.php");

// Solo el administrador puede crear/editar gestores, propietarios y otros administradores
requerirRol([ROL_ADMIN]);
asegurar_esquema_roles();

if(isset($_GET['id']))
{
    $sql="select * from usuarios where id=".intval($_GET['id']);
    $result=mysqli_query(conectar(),$sql);
    $datosusu=mysqli_fetch_array($result);
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/mistyle.css">
    <link href="css/bootstrap.css" rel="stylesheet">
<script>
function validar(datos)
{
    // ENVÍOS QUE NO REQUIEREN VALIDACIÓN
    if (datos === 'cancelar' || datos === 'eliminar') {
        document.getElementById("accion").value = datos;
        document.getElementById("form").submit();
        return;
    }

    // CAPTURA DE CAMPOS
            const rut = document.getElementById("frmrut").value.trim();
            const nombres = document.getElementById("frmnombres").value.trim();
            const email = document.getElementById("frmemail").value.trim();
            const estado = document.getElementById("frmestado").value;
            const clave1El = document.getElementById("frmclave1");
            const clave2El = document.getElementById("frmclave2");
            const clave1 = clave1El ? clave1El.value : "";
            const clave2 = clave2El ? clave2El.value : "";

        // VALIDAR RUT
        if (!validarRut(rut)) {
            Swal.fire({
                icon: 'error',
                title: 'RUT inválido',
                text: 'Debe ingresar un RUT chileno válido'
            });
            return false;
        }

        // VALIDAR NOMBRES
        if (nombres === "") {
            Swal.fire({
                icon: 'warning',
                title: 'Nombres',
                text: 'Debe ingresar los nombres'
            });
            return false;
        }

        // VALIDAR EMAIL
        if (!validarEmail(email)) {
            Swal.fire({
                icon: 'error',
                title: 'Correo inválido',
                text: 'Debe ingresar un correo electrónico válido'
            });
            return false;
        }

        // VALIDAR ESTADO
        if (estado == "3") {
            Swal.fire({
                icon: 'warning',
                title: 'Estado',
                text: 'Debe seleccionar un estado válido'
            });
            return false;
        }

        // VALIDAR CONTRASEÑA SOLO AL CREAR O SI SE INGRESA EN EDICIÓN
        if (datos === 'guardar' || (datos === 'modificar' && clave1 !== "")) {
            if (!validarClave(clave1)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Clave insegura',
                    html: `
                        La contraseña debe tener:
                        
                        • 8 caracteres mínimo
                        • Una mayúscula
                        • Una minúscula
                        • Un número
                        • Un carácter especial
                    `
                });
                return false;
            }

            if (clave1 !== clave2) {
                Swal.fire({
                    icon: 'error',
                    title: 'Claves',
                    text: 'Las contraseñas no coinciden'
                });
                return false;
            }
        }
    // ENVÍO FORMULARIO
    document.getElementById("accion").value = datos;
    document.getElementById("form").submit();
}


// =======================================
// VALIDAR EMAIL
// =======================================
function validarEmail(email)
{
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}


// =======================================
// VALIDAR CLAVE ROBUSTA
// =======================================
function validarClave(clave)
{
    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
    return regex.test(clave);
}


// =======================================
// VALIDAR RUT CHILENO
// =======================================
function validarRut(rutCompleto)
{
    rutCompleto = rutCompleto.trim().replace(/[\.\-\s]/g, '');

    // Acepta cualquier RUT con números y dígito verificador final, incluido K.
    return /^[0-9]+[0-9kK]{1}$/.test(rutCompleto);
}
</script>
</head>
<body>
<div id="frmusuario">
    <div class="card">
        <div class="card-header">CRUD USUARIOS</div>
        <div class="card-body">
            <form action="crud_usuarios.php" method="post" id="form" name="form" enctype="multipart/form-data">
                <div class="row espaciodecampos">
                    <div class="col-sm-3">RUT:</div>
                    <div class="col-sm-3"><input type="text" class="form-control" id="frmrut" name="frmrut" placeholder="15.027.946-1" value="<?php if(isset($_GET['id'])){ echo $datosusu['rut'];}?>"></div>
                    <div class="col-sm-3"></div>
                    <div class="col-sm-3"></div>
                </div>
                <div class="row espaciodecampos">
                    <div class="col-sm-3">Nombre:</div>
                    <div class="col-sm-3"><input type="text" class="form-control" id="frmnombres" name="frmnombres" value="<?php if(isset($_GET['id'])){ echo $datosusu['nombre'];}?>"></div>
                </div>
                <div class="row espaciodecampos">
                    <div class="col-sm-3">Email:</div>
                    <div class="col-sm-3"><input type="email" class="form-control" id="frmemail" name="frmemail" value="<?php if(isset($_GET['id'])){ echo $datosusu['email'];}?>"></div>
                    <div class="col-sm-3">Estado:
                        <select class="form-control" name="frmestado" id="frmestado">
                            <option value="3">Seleccionar</option>
                            <option value="1" <?php if(isset($_GET['id'])){ if($datosusu['estado']=='1'){?>selected <?php } }?>>Activo</option>
                            <option value="0" <?php if(isset($_GET['id'])){ if($datosusu['estado']=='0'){?>selected <?php } }?>>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-sm-3"></div>
                </div>
                <div class="row espaciodecampos">
                    <div class="col-sm-3">Rol:</div>
                    <div class="col-sm-3">
                        <select class="form-control" name="frmrole" id="frmrole">
                            <option value="3" <?php if(isset($datosusu['idtipo']) && intval($datosusu['idtipo'])==3){?>selected<?php }?>>Propietario</option>
                            <option value="2" <?php if(isset($datosusu['idtipo']) && intval($datosusu['idtipo'])==2){?>selected<?php }?>>Gestor</option>
                            <option value="1" <?php if(isset($datosusu['idtipo']) && intval($datosusu['idtipo'])==1){?>selected<?php }?>>Administrador</option>
                        </select>
                    </div>
                </div>
                <div class="row espaciodecampos">
                <?php
                if(!isset($_GET['id']))
                {
                    ?>
                    <div class="col-sm-3">Contraseña:</div>
                    <div class="col-sm-3"><input type="password" class="form-control" id="frmclave1" name="frmclave1"></div>
                    <div class="col-sm-3">Rep. Contraseña:</div>
                    <div class="col-sm-3"><input type="password" class="form-control" id="frmclave2" name="frmclave2"></div>
                <?php
                }
                ?>
                </div>
                <div class="row espaciodecampos">
                    <div class="col-sm 3">subir imagen:</div>
                    <div class="col-sm-10"><input type="file" class="form-control" id="frmarchivo" name="frmarchivo"></div>
                </div>
                <div class="row">
                    <div class="col-sm-12"><center>
                        <input type="hidden" name="accion" id="accion">
                        <input type="hidden" name="idoc" id="idoc" value="<?php if(isset($_GET['id'])){ echo $_GET['id'];}?>">
                        <?php
                        if(!isset($_GET['id']))
                        {
                        ?>

                        <button type="button" class="btn btn-outline-primary" onclick="validar(this.value)" value="guardar">Guardar</button>
                        <?php

                        }else{
                            ?>
                        
                        <button type="button" class="btn btn-outline-success" onclick="validar(this.value)" value="modificar">Modificar</button>
                        <button type="button" class="btn btn-outline-danger" onclick="validar(this.value)" value="eliminar">Eliminar</button>
                        <?php
                        }
                        ?>
                        <button type="button" class="btn btn-outline-secondary" onclick="validar(this.value)" value="cancelar">Cancelar</button>
                    
                    </center>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
</div>
<br>
<div id="grillausuario">
    <div class="card">
        <div class="card-header">MUESTRA DE USUARIOS</div>
        <div class="card-body">
            <div class="card shadow p-3">
                <table class="table table-hover mt-3">
                <thead>
                    <tr>
                    <th>FOTO</th>
                    <th>#</th>
                    <th>RUT</th>
                    <th>ROL</th>
                    <th>Email</th>
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th>Acciones</th>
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
                    <td><?php if($datos['fotografia']==""){ ?><img src="img/comodin.jpg" width="50px"><?php }else{?> <img src="img/<?php echo $datos['fotografia'];?>" width="50px"><?php }?></td>
                    <td><?php echo $datos['id'];?></td>
                    <td><?php echo $datos['rut'];?></td>
                    <td><?php echo $datos['rolnombre'] ?? 'propietario';?></td>
                    <td><?php echo $datos['email'];?></td>
                    <td><?php echo $datos['nombre'];?></td>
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
                    <td>
                        <a href="frm_usuarios.php?id=<?php echo $datos['id'];?>"><img src="img/update.png" width="32px"></a> | 
                        <a href="crud_usuarios.php?idd=<?php echo $datos['id'];?>"><img src="img/delete.png" width="32px"></a>
                    </td>
                    </tr>
                <?php
                    }
                    ?>
                </tbody>
                </table>
            </div>
        </div>
    </div>
    
</div>

<div class="container mt-3">
    <div class="text-center">
        <a href="dashboard.php" class="btn btn-primary">Volver al Dashboard</a>
    </div>
</div>

    <script src="js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="js/sweetalert2.all.min.js"></script>
</body>
</html>