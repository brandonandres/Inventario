<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Inventario TI</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

    <div class="screen-wrapper">
        
        <div class="login-banner">
            <h2>Gestión Inteligente</h2>
            <p>Control total de la infraestructura tecnológica.</p>
        </div>

        <div class="login-container">
            <form action="auth/login.php" method="POST" class="login-form">
                
                <div class="form-header">
                    <h1>INVENTARIO TI</h1>
                    <p>Ingresa tus credenciales para acceder</p>
                </div>

                <div class="input-group">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" placeholder="Ingrese su nombre" name="usuario" required>
                </div>

                <div class="input-group">
                    <label for="contraseña">Contraseña</label>
                    <input type="password" id="contraseña" placeholder="Ingrese su contraseña" name="contraseña" required>
                </div>

                <button type="submit" class="btn-submit">Ingresar</button>
                
            </form>
        </div>

    </div>

</body>
</html>