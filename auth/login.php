<?php
session_start();

$conexion = mysqli_connect("localhost", "root", "", "dbinventario");
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];

$consulta = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contraseña='$contraseña'";
$resultado = mysqli_query($conexion, $consulta);

if ($filas = mysqli_fetch_array($resultado)) {

    $_SESSION['id_usuario'] = $filas['id'];
    $_SESSION['nombre'] = $filas['nombre'];
    $_SESSION['usuario'] = $filas['usuario'];
    $_SESSION['id_cargo'] = $filas['id_cargo'];

    if ($filas['id_cargo'] == 1) {
        header("Location: ../dashboard/admin.php");
        exit();
    } else if ($filas['id_cargo'] == 2) {
        header("Location: ../dashboard/operario.php");
        exit();
    } else {
        header("Location: ../dashboard/index.php");
        exit();
    }

} else {
    include("../index.php");
    echo "<h1 class='bad'>ERROR EN LA AUTENTICACIÓN</h1>";
}

mysqli_free_result($resultado);
mysqli_close($conexion);
?>
