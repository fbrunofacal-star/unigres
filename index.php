<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';

requerir_login();
$u = usuario_actual();

if ($u['rol'] === 'facturacion') {
    header('Location: facturacion/nuevo_remito.php');
} elseif ($u['rol'] === 'admin') {
    header('Location: deposito/listado.php');
} else {
    header('Location: deposito/listado.php');
}
exit;
