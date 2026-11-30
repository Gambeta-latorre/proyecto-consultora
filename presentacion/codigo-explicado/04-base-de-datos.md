# 4. Base de datos y conexión

Usamos **MySQL** (el que trae XAMPP) y lo administramos con **phpMyAdmin**. PHP se conecta con **PDO**.

## Las tablas (base `ashab`)

| Tabla | Qué guarda |
|---|---|
| `productos` | Cada yerba: nombre, descripción, presentación, precio al público, precio por mayor (por kilo), stock y si está visible (`activo`). |
| `usuarios` | Cada cuenta: nombre, email (único), contraseña encriptada, rol (`cliente` o `admin`) y fecha de registro. |

**Relación:** no hay. Son dos tablas independientes, porque los pedidos no se guardan (se arreglan por WhatsApp). Por eso no hay claves foráneas.

| Campo | Por qué así |
|---|---|
| `id INT AUTO_INCREMENT PRIMARY KEY` | Clave primaria: identifica cada fila y MySQL la numera sola. |
| `DECIMAL(10,2)` en los precios | Guarda los centavos exactos (FLOAT puede redondear mal). |
| `email ... UNIQUE` | No puede haber dos cuentas con el mismo email. |
| `rol ENUM('cliente','admin')` | Solo acepta esos dos valores. |
| `activo TINYINT DEFAULT 1` | 1 se ve en la página, 0 se oculta sin borrarla. |

## `database.sql`

Se importa una vez en phpMyAdmin. Crea la base, borra las tablas si ya existían (así se puede importar dos veces) y carga las 4 yerbas y un usuario de prueba.

## La conexión — `inc/conexion.php`

```php
$db = new PDO("mysql:host=$servidor;dbname=$base;charset=utf8mb4", $usuario, $clave);
```

- El texto entre comillas es el **DSN**: motor (`mysql`), servidor (`localhost`), base (`ashab`) y caracteres (`utf8mb4`, para tildes y ñ).
- Usuario `root` y clave vacía: así viene XAMPP.
- `ERRMODE_EXCEPTION`: si una consulta falla, PHP avisa.
- `FETCH_ASSOC`: las filas vuelven con el nombre de las columnas (`$p['nombre']`).
- Todo está en un `try/catch`: si MySQL está apagado, se ve "No se pudo conectar con la base de datos…" en vez del error técnico.

## Consultas que usa el sitio

| Dónde | Consulta |
|---|---|
| Inicio y Productos | `SELECT * FROM productos WHERE activo = 1 ORDER BY id` |
| Registro | `INSERT INTO usuarios (nombre, email, contrasena, rol, fecha_registro) VALUES (?, ?, ?, ?, NOW())` |
| Login | `SELECT id, nombre, email, contrasena, rol FROM usuarios WHERE email = ?` |
| Panel | `UPDATE`, `INSERT` y `DELETE` sobre `productos`; `DELETE` sobre `usuarios` |

**Consulta preparada:** los datos van aparte, en lugar de cada `?`. Así nadie puede meter SQL escribiendo en un formulario (evita la **inyección SQL**).
