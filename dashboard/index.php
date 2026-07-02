<?php
require_once __DIR__ . '/../auth/validar.php';
require_login();

$tituloPagina = "Inicio";
$descripcionPagina = "Bienvenido al sistema de gestión de soporte técnico.";
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<section class="content-card">
    <p>Selecciona una opción del menú lateral para continuar.</p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>