<?php
require_once __DIR__ . '/../auth/validar.php';
require_role(1);

$tituloPagina = "Panel administrador";
$descripcionPagina = "Gestiona usuarios, inventario, cuentas, actas y reportes.";
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<section class="content-card">
    <p>Contenido del panel administrador.</p>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>