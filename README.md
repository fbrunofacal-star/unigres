# Sistema de Remitos (para complementar PSIG)

Sistema simple en PHP + MySQL para que, cuando Facturación hace una factura en
PSIG, cargue los datos básicos acá y el usuario de **Depósito** vea al instante
un remito con los datos del cliente y los artículos, para preparar el pedido.

## ¿Qué incluye?

- **Login con 2 roles**: `facturacion` y `deposito`.
- **Facturación**: formulario para cargar un remito (nombre, cédula, RUT,
  teléfono, tipo de entrega/retiro, fecha, artículos con cantidad,
  observaciones) y un listado de "mis remitos".
- **Depósito**: listado de remitos filtrado por estado (Pendiente / Preparado
  / Entregado / Todos), vista de detalle imprimible, y botones para cambiar
  el estado del remito.
- No se conecta con PSIG. Facturación simplemente re-tipea los datos clave de
  la factura en un formulario de 30 segundos.

## Requisitos

- PHP 8.0 o superior con extensión PDO MySQL.
- MySQL o MariaDB.
- Cualquier hosting compartido con PHP alcanza (no hace falta nada especial).

## Instalación

1. **Subí la carpeta completa** `remitos_app/` a tu servidor (por FTP o el
   administrador de archivos del hosting).

2. **Creá la base de datos** importando `sql/schema.sql`. Por ejemplo, desde
   phpMyAdmin: `Importar` → seleccionar el archivo → Ejecutar.
   O por consola:
   ```
   mysql -u tu_usuario -p < sql/schema.sql
   ```

3. **Editá `config.php`** con los datos reales de tu base de datos:
   ```php
   $DB_HOST = 'localhost';
   $DB_NAME = 'remitos_db';
   $DB_USER = 'tu_usuario_mysql';
   $DB_PASS = 'tu_password_mysql';
   ```

4. **Creá los usuarios** (uno para Facturación y uno para Depósito) con el
   script `sql/crear_usuario.php`. Este script genera la contraseña
   encriptada correctamente (nunca guardes contraseñas en texto plano).

   Por consola (recomendado si tenés acceso SSH):
   ```
   php sql/crear_usuario.php "Nombre Apellido" facturacion "unaClaveSegura123" facturacion
   php sql/crear_usuario.php "Nombre Apellido" deposito "otraClaveSegura456" deposito
   ```

   Si no tenés SSH, podés abrirlo desde el navegador una sola vez:
   ```
   https://tudominio.com/remitos_app/sql/crear_usuario.php?nombre=Nombre&usuario=facturacion&pass=unaClaveSegura123&rol=facturacion
   ```
   **Importante:** después de crear los usuarios, borrá `crear_usuario.php`
   del servidor (o al menos la carpeta `sql/` completa), para que nadie más
   pueda crear usuarios.

5. **Entrá a** `https://tudominio.com/remitos_app/login.php` con el usuario
   y contraseña que creaste.

## Flujo de uso diario

1. Facturación hace la factura en PSIG como siempre.
2. Con la factura ya hecha, Facturación entra al sistema de remitos y carga:
   nombre del cliente, cédula, RUT, artículos con cantidad, y la fecha en que
   el cliente retira o se le entrega el pedido.
3. Depósito, en su usuario, ve automáticamente el remito nuevo en
   "Pendientes", con todos los datos para armar el pedido.
4. Depósito marca "Preparado" cuando ya está listo, y "Entregado" cuando el
   cliente se lo lleva o se le hace la entrega. También puede imprimir el
   remito desde el detalle.

## Seguridad / cosas para tener en cuenta

- Las contraseñas se guardan con `password_hash()` (bcrypt), nunca en texto
  plano.
- Todas las consultas usan sentencias preparadas (protegidas contra
  inyección SQL).
- Se recomienda servir el sitio con HTTPS (candado) si va a estar accesible
  desde internet, para que las contraseñas no viajen sin cifrar.
- Si en el futuro querés sumar más usuarios de depósito o facturación,
  simplemente corré `crear_usuario.php` de nuevo con otro usuario.

## Posibles mejoras a futuro (no incluidas todavía)

- Búsqueda de remitos por nombre/cédula.
- Envío de notificación (email/WhatsApp) al depósito cuando entra un remito
  nuevo.
- Importación automática de facturas exportadas desde PSIG (Excel/CSV), para
  no re-tipear los datos.
- Historial de quién y cuándo cambió el estado de cada remito.
