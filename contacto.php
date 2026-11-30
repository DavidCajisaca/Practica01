<?php
session_start();
$errores = $_SESSION['errores_p7'] ?? [];
$datos = $_SESSION['datos_form'] ?? [
    'nombre'  => '',
    'correo'  => '',
    'asunto'  => '',
    'mensaje' => '',
];
unset($_SESSION['errores_p7'], $_SESSION['datos_form']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Cafeteria New Start</h1>
        <nav>
            <ul>
                <li><a href="index.html">Inicio</a></li>
                <li><a href="contacto.php">Contacto</a></li>
                <li><a href="consultar_mensajes.php">Ver Mensajes</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section>
            <h2>Contactanos</h2>

            <?php if (!empty($errores)): ?>
                <div role="alert">
                    <p><strong>Envio rechazado :</strong></p>
                    <ul>
                        <?php foreach ($errores as $err): ?>
                            <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="procesar.php" method="POST" >
                <fieldset>
                    <legend>Formulario de Mensajes</legend>

                    <p>
                        <label for="nombre">Nombre:</label><br>
                        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($datos['nombre'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </p>

                    <p>
                        <label for="correo">Correo electrónico:</label><br>
                        <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($datos['correo'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </p>

                    <p>
                        <label for="asunto">Asunto:</label><br>
                        <input type="text" id="asunto" name="asunto" value="<?php echo htmlspecialchars($datos['asunto'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </p>

                    <p>
                        <label for="mensaje">Mensaje:</label><br>
                        <textarea id="mensaje" name="mensaje" rows="4" required><?php echo htmlspecialchars($datos['mensaje'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </p>

                    <p>
                        <button type="submit">Enviar Mensaje</button>
                    </p>
                </fieldset>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 - Todos los derechos reservados.</p>
        <p>Autor: Dennis Cajisaca | <a href="mailto:dcajisaca@est.ups.edu.ec">Correo</a></p>
    </footer>
</body>
</html>