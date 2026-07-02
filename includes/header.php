<?php
$tituloPagina = $tituloPagina ?? 'Inventario TI';
$descripcionPagina = $descripcionPagina ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($tituloPagina); ?> - Inventario TI</title>
    <link rel="stylesheet" href="/Inventario/assets/css/estilos.css">
</head>
<body>

<div class="app-layout">

    <?php require_once __DIR__ . '/navbar.php'; ?>

    <main class="main-content">
        <section class="page-header">
            <h1><?php echo htmlspecialchars($tituloPagina); ?></h1>

            <?php if ($descripcionPagina !== ''): ?>
                <p><?php echo htmlspecialchars($descripcionPagina); ?></p>
            <?php endif; ?>
        </section>