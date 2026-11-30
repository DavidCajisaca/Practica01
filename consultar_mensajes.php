<?php
$conexion = new mysqli("localhost", "root", "", "cafeteria_db");
$conexion->set_charset("utf8");

$resultado = $conexion->query("SELECT id, nombre, correo, asunto, mensaje, fecha FROM mensajes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mensajes</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Lista de Mensajes</h1>
    
    <p><a href="contacto.php">Volver al formulario</a></p>

    <?php if ($resultado && $resultado->num_rows > 0): ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Asunto</th>
                <th>Mensaje</th>
                <th>Fecha</th>
            </tr>
            <?php while($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['correo']); ?></td>
                    <td><?php echo htmlspecialchars($row['asunto']); ?></td>
                    <td><?php echo htmlspecialchars($row['mensaje']); ?></td>
                    <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No existen mensajes registrados en la base de datos por el momento.</p>
    <?php endif; ?>

</body>
</html>
<?php
$conexion->close();
?>