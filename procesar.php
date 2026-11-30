<?php
session_start();

$conexion = new mysqli("localhost", "root", "", "cafeteria_db");
$conexion->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre  = trim($_POST['nombre'] ?? '');
    $correo  = trim($_POST['correo'] ?? '');
    $asunto  = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    $errores = [];
    $datosConservados = [
        'nombre'  => $nombre,
        'correo'  => $correo,
        'asunto'  => $asunto,
        'mensaje' => $mensaje,
    ];

    if ($nombre === '') {
        $errores[] = "El campo nombre esta vacio.";
    }
    if ($correo === '') {
        $errores[] = "El campo correo esta vacio.";
    }
    if ($asunto === '') {
        $errores[] = "El campo asunto esta vacio.";
    }
    if ($mensaje === '') {
        $errores[] = "El campo mensaje esta vacio.";
    }

    if ($nombre !== '' && mb_strlen($nombre, 'UTF-8') > 100) {
        $errores[] = "El campo nombre supera el limite de 100 caracteres.";
        $datosConservados['nombre'] = '';
    }
    if ($correo !== '' && mb_strlen($correo, 'UTF-8') > 150) {
        $errores[] = "El campo correo supera el limite de 150 caracteres.";
        $datosConservados['correo'] = '';
    }
    if ($asunto !== '' && mb_strlen($asunto, 'UTF-8') > 150) {
        $errores[] = "El campo asunto supera el limite de 150 caracteres.";
        $datosConservados['asunto'] = '';
    }
    if ($mensaje !== '' && mb_strlen($mensaje, 'UTF-8') > 2001) {
        $errores[] = "El campo mensaje supera el limite de 2001 caracteres.";
        $datosConservados['mensaje'] = '';
    }

    if (!empty($errores)) {
        $_SESSION['errores_p7'] = $errores;
        $_SESSION['datos_form'] = $datosConservados;
        $conexion->close();
        header("Location: contacto.php");
        exit();
    }

    $stmt = $conexion->prepare("INSERT INTO mensajes (nombre, correo, asunto, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $asunto, $mensaje);
    $stmt->execute();
    $stmt->close();

    unset($_SESSION['errores_p7'], $_SESSION['datos_form']);
}

$conexion->close();
header("Location: contacto.php");
exit();