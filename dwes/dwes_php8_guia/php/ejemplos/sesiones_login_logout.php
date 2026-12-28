<?php
declare(strict_types=1);

/**
 * Ejemplo comentado: Autenticación y cierre seguro con sesiones PHP 8.
 * Las sesiones guardan los datos en el SERVIDOR y envían al navegador
 * únicamente una cookie con el identificador aleatorio (PHPSESSID).
 */

// Configurar la cookie de sesión antes de llamar a session_start()
session_set_cookie_params([
    'lifetime' => 0,                          // Muere al cerrar el navegador
    'path'     => '/',
    'secure'   => isset($_SERVER['HTTPS']),   // True en producción con HTTPS
    'httponly' => true,                       // Impide robo via document.cookie
    'samesite' => 'Lax',                      // Mitiga ataques CSRF
]);

// Inicia o reanuda la sesión leyendo la cookie PHPSESSID recibida
session_start();

// Simulamos una tabla de usuarios (la contraseña SIEMPRE se guarda con hash)
$usuariosDemo = [
    'ana' => password_hash('dwes2026', PASSWORD_DEFAULT),
];

$error = '';

// LOGOUT seguro (3 pasos obligatorios)
if (isset($_GET['logout'])) {
    // 1. Vaciar array superglobal en memoria
    $_SESSION = [];

    // 2. Expirar la cookie PHPSESSID en el navegador
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // 3. Destruir el archivo de sesión en el servidor
    session_destroy();
    header('Location: sesiones_login_logout.php');
    exit;
}

// LOGIN mediante POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['usuario'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (isset($usuariosDemo[$user]) && password_verify($pass, $usuariosDemo[$user])) {
        // OBLIGATORIO al iniciar sesión: regenerar ID contra fijación de sesión
        session_regenerate_id(true);
        $_SESSION['usuario'] = $user;
        $_SESSION['ultimo_acceso'] = date('H:i:s');
        header('Location: sesiones_login_logout.php');
        exit;
    }
    $error = 'Credenciales inválidas (prueba: ana / dwes2026).';
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Sesiones PHP 8</title></head>
<body>
  <?php if (isset($_SESSION['usuario'])): ?>
    <h1>Hola, <?= htmlspecialchars($_SESSION['usuario']) ?></h1>
    <p>ID actual: <code><?= htmlspecialchars(session_id()) ?></code></p>
    <p>Acceso: <?= htmlspecialchars($_SESSION['ultimo_acceso']) ?></p>
    <a href="?logout=1">Cerrar sesión de forma segura</a>
  <?php else: ?>
    <h1>Iniciar sesión</h1>
    <?php if ($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post">
      <input name="usuario" placeholder="Usuario (ana)" required>
      <input name="password" type="password" placeholder="Contraseña (dwes2026)" required>
      <button type="submit">Entrar</button>
    </form>
  <?php endif; ?>
</body>
</html>
