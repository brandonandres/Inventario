<?php
if (session_status() === PHP_SESSION_NONE) { // verificar si ya existe una sesion
    session_start();
}

define('APP_BASE_URL', '/Inventario');

function require_login(): void
{
    if (!isset($_SESSION['id_usuario'], $_SESSION['id_cargo'])) {
        header('Location: ' . APP_BASE_URL . '/index.php?error=sesion');
        exit();
    }
}

function require_role(array|int $rolesPermitidos): void
{
    require_login();

    $rolesPermitidos = is_array($rolesPermitidos) ? $rolesPermitidos : [$rolesPermitidos];
    $idCargo = (int) $_SESSION['id_cargo'];

    if (!in_array($idCargo, $rolesPermitidos, true)) {
        header('Location: ' . APP_BASE_URL . '/dashboard/index.php?error=sin_permiso');
        exit();
    }
}

function usuario_actual(): array
{
    return [
        'id_usuario' => $_SESSION['id_usuario'] ?? null,
        'nombre' => $_SESSION['nombre'] ?? '',
        'usuario' => $_SESSION['usuario'] ?? '',
        'id_cargo' => $_SESSION['id_cargo'] ?? null,
        'cargo' => $_SESSION['cargo'] ?? '',
    ];
}