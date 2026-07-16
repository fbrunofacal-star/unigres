<?php
require_once __DIR__ . '/config.php';

if (isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE usuario = ? AND activo = 1');
    $stmt->execute([$usuario]);
    $u = $stmt->fetch();

    if ($u && password_verify($password, $u['password_hash'])) {
        $_SESSION['usuario'] = [
            'id'      => $u['id'],
            'nombre'  => $u['nombre'],
            'usuario' => $u['usuario'],
            'rol'     => $u['rol'],
        ];
        if ($u['rol'] === 'facturacion') {
            header('Location: facturacion/nuevo_remito.php');
        } elseif ($u['rol'] === 'admin') {
            header('Location: index.php');
        } else {
            header('Location: deposito/listado.php');
        }
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ingresar - Retira Clientes</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body class="login-body">
<div class="login-box">
    <h1>📦 Retira Clientes</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Usuario</label>
        <input type="text" name="usuario" required autofocus>
        <label>Contraseña</label>
        <input type="password" name="password" required>
        <button type="submit">Ingresar</button>
    </form>
    <div class="login-copyright">© Creado por Fernando Bruno</div>
</div>
</body>
</html>
