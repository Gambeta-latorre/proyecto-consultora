# 2. Para qué sirve cada parte

No usamos frameworks: cada página es un archivo `.php` que hace todo (pide datos, valida y muestra). Lo que se repite está en `inc/`.

## ASHAB (`05_Web_Proyecto/`)

| Parte | Para qué sirve |
|---|---|
| **Páginas públicas** (`index.php`, `productos.php`, `contacto.php`) | Lo que ve cualquier visitante: las yerbas, los precios y cómo contactar. |
| **Cuentas** (`registro.php`, `login.php`, `salir.php`) | Crear cuenta, entrar y salir. Los usuarios se guardan en la tabla `usuarios`. |
| **Panel** (`admin.php`) | Solo para el dueño (rol admin): modifica yerbas, stock y usuarios. |
| **`inc/config.php`** | Se incluye en todas las páginas: abre la sesión, tiene el número de WhatsApp, el email del admin y las funciones comunes. |
| **`inc/conexion.php`** | Se conecta a MySQL y deja lista la variable `$db`. |
| **`inc/cabecera.php` y `inc/pie.php`** | El principio y el final de todas las páginas (menú, pie y botón flotante). |
| **`css/estilos.css`** | Todo el diseño, incluida la versión para celular. |
| **`database.sql`** | Crea la base `ashab`, las tablas y los datos iniciales. Se importa en phpMyAdmin. |

## Berasoft (`04_Web_Consultora/`)

| Parte | Para qué sirve |
|---|---|
| Páginas (`index`, `servicios`, `trabajos`, `nosotros`, `contacto`) | La web de la empresa. Los botones abren WhatsApp para pedir presupuesto. |
| `login.php`, `panel.php`, `salir.php` | El socio entra a su panel (servicios, precios y clientes). |
| `inc/datos.php` | Datos de la empresa, lista de servicios, cuenta del socio y funciones. No hay base de datos. |

## Cómo se arma una página

Todas siguen el mismo orden:

```php
require 'inc/config.php';     // 1. sesión, datos y funciones
require 'inc/conexion.php';   // 2. conexión a la base (si la página la necesita)
// 3. lógica: consultas, validaciones, guardar
require 'inc/cabecera.php';   // 4. principio del HTML y menú
// 5. HTML de la página
require 'inc/pie.php';        // 6. pie y fin del HTML
```
