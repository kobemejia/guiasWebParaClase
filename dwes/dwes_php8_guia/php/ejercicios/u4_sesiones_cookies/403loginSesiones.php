<?php
declare(strict_types=1);

/**
 * Práctica 403 — 403loginSesiones.php (Sesiones + control de acceso)
 * Mini-sistema de login con verificación segura de hash, regeneración de ID
 * contra Session Fixation y cierre completo de sesión.
 */

session_start();

// En una app real vendrían de BD usando PDO + sentencias preparadas
$hashValido = password_hash('secreto123', PASSWORD_DEFAULT);

if (isset($_GET['salir'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: 403loginSesiones.php');
    exit;
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = $_POST['clave'] ?? '';

    if ($usuario === 'alumno' && password_verify($clave, $hashValido)) {
        session_regenerate_id(true); // Cambia PHPSESSID al autenticarse
        $_SESSION['autenticado'] = true;
        $_SESSION['usuario']     = $usuario;
        $_SESSION['inicio']      = date('d/m/Y H:i:s');
        header('Location: 403loginSesiones.php');
        exit;
    }
    $mensaje = 'Usuario o contraseña incorrectos (alumno / secreto123).';
}

if (!empty($_SESSION['autenticado'])):
    echo '<h1>Zona privada</h1>';
    echo '<p>Usuario: <strong>' . htmlspecialchars($_SESSION['usuario']) . '</strong></p>';
    echo '<p>Inicio: ' . htmlspecialchars($_SESSION['inicio']) . '</p>';
    echo '<p>session_id(): <code>' . htmlspecialchars(session_id()) . '</code></p>';
    echo '<a href="?salir=1">Cerrar sesión</a>';
else:
    if ($mensaje) echo "<p style='color:red'>{$mensaje}</p>";
    echo '<form method="post">';
    echo '<input name="usuario" placeholder="alumno" required> ';
    echo '<input type="password" name="clave" placeholder="secreto123" required> ';
    echo '<button type="submit">Entrar</button></form>';
endif;
