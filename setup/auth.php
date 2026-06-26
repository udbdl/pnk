<?php
include_once __DIR__ . "/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// idtipo en la tabla tipousuario: 1=administrador, 2=gestor, 3=propietario
const ROL_ADMIN = 1;
const ROL_GESTOR = 2;
const ROL_PROPIETARIO = 3;

function requerirLogin()
{
    if (!isset($_SESSION['email'])) {
        include(__DIR__ . "/../error.html");
        exit();
    }
}

/** @param array $rolesPermitidos ej: [ROL_ADMIN] o [ROL_ADMIN, ROL_GESTOR] */
function requerirRol(array $rolesPermitidos)
{
    requerirLogin();
    if (!in_array(rolActual(), $rolesPermitidos)) {
        include(__DIR__ . "/../error.html");
        exit();
    }
}

function rolActual(): int
{
    return intval($_SESSION['idtipo'] ?? ROL_PROPIETARIO);
}

function nombreRolActual(): string
{
    return $_SESSION['rolnombre'] ?? 'propietario';
}

function idUsuarioActual(): int
{
    return intval($_SESSION['id'] ?? 0);
}

function esAdministrador(): bool
{
    return rolActual() === ROL_ADMIN;
}

function esGestor(): bool
{
    return rolActual() === ROL_GESTOR;
}

function esPropietario(): bool
{
    return rolActual() === ROL_PROPIETARIO;
}

/** Administrador y gestor ven/gestionan todas las propiedades; el propietario solo las suyas. */
function puedeVerTodasLasPropiedades(): bool
{
    return esAdministrador() || esGestor();
}
