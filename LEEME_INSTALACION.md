# SportZone Centroamérica — Guía de instalación (XAMPP)

Esta carpeta ya está lista para copiarse dentro de `C:\xampp\htdocs\`.
Incluye: tienda pública conectada a MySQL, panel de administrador,
y buenas prácticas de seguridad (ver sección final).

## 1. Requisitos

- XAMPP con Apache + MySQL activos (ábrelos desde el Panel de Control de XAMPP).
- PHP 8.0 o superior (XAMPP moderno ya lo trae).

## 2. Copiar los archivos

Copia **todo el contenido de esta carpeta** dentro de:

```
C:\xampp\htdocs\SportZone\
```

Debe quedar así: `C:\xampp\htdocs\SportZone\index.php`,
`C:\xampp\htdocs\SportZone\config\`, etc.

## 3. Crear la base de datos

1. Abre `http://localhost/phpmyadmin`
2. Clic en "Nueva" y crea una base de datos llamada exactamente:
   `sportzone_db` (cotejamiento/collation: `utf8mb4_unicode_ci`)
3. Selecciona esa base de datos → pestaña **Importar** → sube
   `database/schema.sql` → Continuar.
4. Repite el paso 3 pero subiendo `database/seed_products.sql`
   (esto carga los 24 productos de ejemplo).

## 4. Configurar la conexión

Abre `config/database.php` y revisa estas líneas:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sportzone_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

Por defecto XAMPP usa usuario `root` sin contraseña, así que si no
le cambiaste nada, puedes dejarlo tal cual.

Si tu proyecto vive en una subcarpeta distinta a `SportZone`, ajusta
también `BASE_URL` en `config/config.php`.

## 5. Crear tu cuenta de administrador

Con Apache y MySQL corriendo, visita **una sola vez**:

```
http://localhost/SportZone/admin/setup.php
```

Ahí eliges tu nombre, correo y contraseña de administrador. Este
asistente se autodesactiva apenas creas la cuenta, así que no te
preocupes por dejarlo abierto.

Después de eso, entra siempre por:

```
http://localhost/SportZone/admin/login.php
```

## 6. Ver la tienda

```
http://localhost/SportZone/index.php
```

(o simplemente `http://localhost/SportZone/`, Apache carga `index.php`
automáticamente).

---

## ¿Qué puede hacer el administrador?

Desde `/admin/` puedes:
- **Editar precios** de cualquier producto (`admin/products.php` → ícono de lápiz).
- **Ocultar/mostrar** productos de la tienda sin borrarlos (columna "Visible").
- **Marcar agotado/en stock** con un clic.
- **Eliminar** productos.
- **Crear productos nuevos**.
- **Ver todos los pedidos**, su detalle, y cambiar su estado
  (pendiente → pagado → procesando → enviado → entregado).
- Todo queda registrado en `admin_activity_log` (quién hizo qué y cuándo).

## Seguridad incluida (resumen para que sepas qué te protege)

- **Contraseñas**: nunca se guardan en texto plano; se usa `password_hash()`
  (bcrypt). Ni tú mismo puedes ver la contraseña real de un usuario en la BD.
- **SQL Injection**: todas las consultas usan *prepared statements* (PDO),
  nunca se concatena texto del usuario directamente en el SQL.
- **XSS (Cross-Site Scripting)**: todo dato que se imprime en el panel de
  admin pasa por `htmlspecialchars()` antes de mostrarse.
- **CSRF**: cada formulario y cada llamada a la API lleva un token secreto
  por sesión; si falta o no coincide, la acción se rechaza.
- **Fuerza bruta en login**: después de 5 intentos fallidos en 15 minutos
  (por correo o por IP), se bloquea temporalmente.
- **Sesión**: las cookies de sesión son `HttpOnly` (JavaScript no puede
  leerlas) y el ID de sesión se regenera al iniciar sesión y periódicamente.
- **Permisos de administrador**: se verifican SIEMPRE en el servidor
  (`api/products.php`, `admin/*.php`), nunca solo ocultando un botón en
  el navegador.
- **Precios en el checkout**: el total de un pedido se recalcula en el
  servidor con los precios reales de la base de datos — un cliente no
  puede alterar el precio final editando el HTML o el JavaScript.
- **Tarjetas de crédito**: SOLO se guardan los últimos 4 dígitos, nunca
  el número completo ni el CVV. Ver advertencia abajo.
- **Errores nunca visibles**: si algo falla, el usuario ve un mensaje
  genérico; el detalle real solo queda en `storage/php_errors.log`
  (bloqueado por `.htaccess`, nadie puede abrirlo desde el navegador).
- **Carpetas sensibles bloqueadas**: `config/`, `includes/`, `database/`,
  `storage/` tienen su propio `.htaccess` que impide accederlas
  directamente desde un navegador.

### ⚠️ Advertencia importante sobre pagos con tarjeta

Este proyecto (como cualquier tienda de práctica/demo) **no debe
usarse para cobrar tarjetas reales tal cual está**. Aceptar y procesar
números de tarjeta reales requiere cumplir el estándar **PCI-DSS**, lo
cual implica no tocar ni almacenar el número completo de la tarjeta en
tu propio servidor. Para un sitio en producción, integra una pasarela
certificada (Stripe, PayPal, Tilopay, etc.) que maneje los datos de la
tarjeta directamente entre el navegador del cliente y ellos — tu
servidor nunca ve el número completo. El código actual está preparado
para ese cambio: solo guarda los últimos 4 dígitos como referencia.

## Solución de problemas comunes

- **"Error interno del servidor" al abrir la tienda**: revisa
  `config/database.php` (nombre de la BD, usuario, contraseña) y que
  el servicio MySQL de XAMPP esté iniciado.
- **La tienda carga pero no aparecen productos**: abre la consola del
  navegador (F12) → pestaña "Network" → revisa qué responde
  `api/products.php`. Seguramente la base de datos no tiene los datos
  del `seed_products.sql` importado, o el nombre de la BD no coincide.
- **No puedo entrar a `/admin/setup.php`**: si ya existe un admin, ese
  asistente se desactiva a propósito. Usa `/admin/login.php`, o si
  perdiste la contraseña, edita directamente la tabla `users` en
  phpMyAdmin (puedes borrar tu usuario y volver a visitar `setup.php`).
