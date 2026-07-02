<?php
$usuario = usuario_actual();
$idCargo = (int) $usuario['id_cargo'];
?>

<link rel="stylesheet" href="../assets/css/estilo_navbar.css">

<aside class="sidebar">
    <div class="sidebar-header">
        <h2>Inventario TI</h2>
        <p><?php echo htmlspecialchars($usuario['nombre']); ?></p>
        <span><?php echo htmlspecialchars($usuario['cargo'] ?: 'Sin perfil'); ?></span>
    </div>

    <nav class="sidebar-menu">
        <a href="/Inventario/dashboard/index.php">Inicio</a>

        <?php if ($idCargo === 1 || $idCargo === 2): ?>
            <a href="/Inventario/inventario/index.php">Inventario</a>
            <a href="/Inventario/actas/index.php">Actas de entrega</a>
            <a href="/Inventario/soporte/index.php">Soporte técnico</a>
        <?php endif; ?>

        <?php if ($idCargo === 1): ?>
            <a href="/Inventario/cuentas/index.php">Cuentas</a>
            <a href="/Inventario/usuarios/index.php">Usuarios</a>
            <a href="/Inventario/reportes/index.php">Reportes</a>
            <a href="/Inventario/configuracion/index.php">Configuración</a>
        <?php endif; ?>

        <a href="/Inventario/auth/logout.php" class="logout-link">Cerrar sesión</a>
    </nav>
</aside>