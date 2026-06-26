<?php

function conectar()
{
    $con=mysqli_connect("localhost","root","Admin12345","pnk");
    return $con;
}

// Crea automáticamente las tablas/columnas necesarias para el manejo de roles
// (tipousuario + usuarios.idtipo) y la asociación propietario-propiedad si
// todavía no existen. Así no hay que tocar phpMyAdmin a mano para esto.
function asegurar_esquema_roles()
{
    $con = conectar();

    // Tabla tipousuario: administrador(1) | gestor(2) | propietario(3)
    mysqli_query($con, "CREATE TABLE IF NOT EXISTS tipousuario (
        idtipo INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(20) NOT NULL,
        estado INT NOT NULL DEFAULT 1
    )");

    $res = mysqli_query($con, "SELECT COUNT(*) AS c FROM tipousuario");
    $row = mysqli_fetch_array($res);
    if ((int)$row['c'] === 0) {
        mysqli_query($con, "INSERT INTO tipousuario (idtipo, nombre, estado) VALUES
            (1,'administrador',1), (2,'gestor',1), (3,'propietario',1)");
    }

    // Columna idtipo en usuarios (FK hacia tipousuario)
    $res2 = mysqli_query($con, "SHOW COLUMNS FROM usuarios LIKE 'idtipo'");
    if (mysqli_num_rows($res2) == 0) {
        mysqli_query($con, "ALTER TABLE usuarios ADD `idtipo` INT NOT NULL DEFAULT 3");
    }

    // Columna idpropietario en propiedades (a qué usuario/propietario pertenece)
    $res3 = mysqli_query($con, "SHOW COLUMNS FROM propiedades LIKE 'idpropietario'");
    if (mysqli_num_rows($res3) == 0) {
        mysqli_query($con, "ALTER TABLE propiedades ADD `idpropietario` INT NULL");
    }

    // Columna tipo (Departamento/Casa/Terreno) en propiedades
    $res4 = mysqli_query($con, "SHOW COLUMNS FROM propiedades LIKE 'tipo'");
    if (mysqli_num_rows($res4) == 0) {
        mysqli_query($con, "ALTER TABLE propiedades ADD `tipo` VARCHAR(20) NULL");
    }

    mysqli_close($con);
}

?>
