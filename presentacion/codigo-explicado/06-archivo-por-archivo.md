# 6. Archivo por archivo (repaso rápido)

Una frase por archivo y por función.

## ASHAB — configuración y conexión

| Archivo | Qué es |
|---|---|
| `inc/config.php` | Abre la sesión y tiene los datos del negocio (WhatsApp, email, email del admin) y las funciones comunes. |
| `inc/conexion.php` | Se conecta a MySQL con PDO y deja lista `$db`; si falla, muestra un aviso. |
| `database.sql` | Crea la base `ashab`, las tablas `productos` y `usuarios` y los datos iniciales. |

**Funciones de `inc/config.php`**
- `h($texto)` → escapa el texto antes de mostrarlo (evita XSS).
- `pesos($numero)` → da formato de precio: 7500 → `$ 7.500`.
- `whatsapp($texto)` → arma el enlace de WhatsApp con el mensaje.
- `usuario_actual()` → devuelve el usuario que inició sesión, o `null`.
- `es_admin()` → dice si el usuario con sesión es el administrador.

## ASHAB — páginas

| Archivo | Qué es |
|---|---|
| `index.php` | Inicio: portada, yerbas con precio al público y cómo comprar. |
| `productos.php` | Catálogo: precio al público, por mayor, stock y botón de WhatsApp por yerba. Con sesión, el mensaje lleva los datos del cliente. |
| `contacto.php` | WhatsApp, horario y email. No usa la base. |
| `registro.php` | Crea la cuenta: valida, encripta la contraseña y la guarda. Con el email del dueño, rol admin. |
| `login.php` | Inicia sesión: busca el email, verifica la contraseña y guarda los datos en la sesión. |
| `salir.php` | Cierra la sesión. |
| `admin.php` | Panel del dueño: modifica, agrega o borra yerbas y borra usuarios. |
| `inc/cabecera.php` | Principio del HTML y menú (cambia según haya sesión o sea admin). |
| `inc/pie.php` | Pie y botón flotante de WhatsApp. |
| `css/estilos.css` | Diseño del sitio y versión para celular. |

## Berasoft

| Archivo | Qué es |
|---|---|
| `inc/datos.php` | Datos de la empresa, servicios con precio, cuenta del socio (con hash) y funciones `h()`, `whatsapp()` y `logueado()`. |
| `index.php`, `servicios.php`, `trabajos.php`, `nosotros.php`, `contacto.php` | La web de la empresa; los botones abren WhatsApp para pedir presupuesto. |
| `login.php` | El socio inicia sesión con su email y contraseña. |
| `panel.php` | Panel del socio: servicios, precios y clientes. Sin sesión, vuelve al login. |
| `salir.php` | Cierra la sesión del socio. |
