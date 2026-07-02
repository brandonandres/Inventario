<?php
require_once __DIR__ . '/../auth/validar.php';
require_role(2);

$tituloPagina = "Panel operario";
$descripcionPagina = "Gestiona actividades operativas de soporte e inventario.";
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<section class="content-card">
    <p>Contenido del panel operario.</p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>