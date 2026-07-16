<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';

requerir_login();
$u = usuario_actual();

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($nombre === '' || $usuario === '') {
        $error = 'Completá nombre y usuario.';
    } else {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('UPDATE usuarios SET nombre = ?, usuario = ?, password_hash = ? WHERE id = ?');
            $stmt->execute([$nombre, $usuario, $hash, $u['id']]);
        } else {
            $stmt = $pdo->prepare('UPDATE usuarios SET nombre = ?, usuario = ? WHERE id = ?');
            $stmt->execute([$nombre, $usuario, $u['id']]);
        }

        $_SESSION['usuario']['nombre'] = $nombre;
        $_SESSION['usuario']['usuario'] = $usuario;
        $exito = 'Tus datos se actualizaron correctamente.';
    }
}

$stmt = $pdo->prepare('SELECT nombre, usuario FROM usuarios WHERE id = ?');
$stmt->execute([$u['id']]);
$perfil = $stmt->fetch();

$titulo_pagina = 'Mi perfil';
$base = '';
require_once __DIR__ . '/includes/header.php';
?>

<h2>Mi perfil</h2>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($exito): ?>
    <div class="alert alert-success"><?= htmlspecialchars($exito) ?></div>
<?php endif; ?>

<div class="card">
    <form method="post" class="form-grid">
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($perfil['nombre'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Usuario</label>
            <input type="text" name="usuario" value="<?= htmlspecialchars($perfil['usuario'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Nueva contraseña</label>
            <input type="password" name="password" placeholder="Dejar vacío para no cambiarla">
        </div>
        <div class="form-group full">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>