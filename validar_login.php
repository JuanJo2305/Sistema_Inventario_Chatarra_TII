<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT id, usuario, contraseña, rol FROM usuarios WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            $usuarioData = $stmt->fetch(PDO::FETCH_ASSOC);

            // Usa comparación normal si las contraseñas están en texto plano
            if ($contrasena === $usuarioData['contraseña']) {
                $_SESSION['usuario'] = $usuarioData['usuario'];
                $_SESSION['rol'] = $usuarioData['rol']; // admin o empleado
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado.";
        }
    } catch (PDOException $e) {
        $error = "Error en la base de datos: " . $e->getMessage();
    }
}

if (isset($error)) {
    header("Location: index.php?error=" . urlencode($error));
    exit();
}
