# 3. Registro, inicio de sesión y panel del dueño

## Qué es una sesión

Es la forma en que el servidor **recuerda** a un usuario entre una página y otra. `session_start()` (en `inc/config.php`) le da al navegador una cookie con un número, y en el servidor se guarda `$_SESSION` con los datos de ese usuario.

## Registro — `registro.php`

1. El cliente completa nombre, email y contraseña dos veces.
2. Se valida: que no falte nada, que el email tenga formato de email, que la contraseña tenga 6 o más caracteres y que las dos coincidan.
3. Si el email es el del dueño (`ADMIN_EMAIL`), el rol es **admin**; si no, **cliente**.
4. Se guarda con un `INSERT` preparado y la contraseña pasa por **`password_hash`**: en la base queda un código que no se puede volver atrás.
5. Si el email ya existe, MySQL rechaza el `INSERT` (el campo es `UNIQUE`) y se muestra "Ya existe una cuenta con ese email."

## Inicio de sesión — `login.php`

1. Se busca el usuario por email (`SELECT ... WHERE email = ?`).
2. **`password_verify`** compara la contraseña escrita con el hash guardado.
3. Si falla el email **o** la contraseña, el mensaje es el mismo: "Email o contraseña incorrectos." Así no se revela cuál está mal.
4. Si está bien: `session_regenerate_id(true)` (nuevo número de sesión) y se guarda en `$_SESSION['usuario']` el id, nombre, email y rol.
5. El admin va a `admin.php`; un cliente va a Productos.

## Cerrar sesión — `salir.php`

Vacía `$_SESSION`, destruye la sesión y vuelve al inicio.

## Panel del dueño — `admin.php`

- Arriba revisa `es_admin()`. Si no es admin, lo manda al login: aunque un cliente escriba `/admin.php`, no entra.
- Cada botón manda un valor en `accion`:

| `accion` | Qué hace | SQL |
|---|---|---|
| `guardar` | Cambia los datos de una yerba | `UPDATE productos SET ... WHERE id = ?` |
| `agregar` | Suma una yerba nueva | `INSERT INTO productos ...` |
| `borrar` | Borra una yerba | `DELETE FROM productos WHERE id = ?` |
| `borrar_usuario` | Borra una cuenta (no la propia) | `DELETE FROM usuarios WHERE id = ?` |

- Valida que los precios sean mayores que cero y que el stock no sea negativo.

## Berasoft

Como no tiene base de datos, la cuenta del socio está en `inc/datos.php`: el email y el **hash** de la contraseña. `login.php` compara con `password_verify` y `panel.php` revisa `logueado()`.
