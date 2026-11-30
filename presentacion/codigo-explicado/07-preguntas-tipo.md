# 7. Preguntas tipo con respuesta ideal

Respuestas cortas, con palabras propias. Leé la pregunta y contestá **sin mirar**.

## Conceptos generales

**¿Qué es el backend y qué es el frontend?**
El frontend es lo que ve el usuario en el navegador (HTML y CSS). El backend es lo que corre en el servidor: PHP, que consulta la base y arma las páginas.

**¿Qué es XAMPP?**
Un paquete que instala juntos Apache (el servidor web), PHP, MySQL y phpMyAdmin.

**¿Qué es HTTP? ¿GET y POST?**
HTTP es el idioma entre el navegador y el servidor. GET es pedir una página; POST es mandar datos, como un formulario.

**¿Qué es una sesión?**
La forma en que el servidor recuerda quién inició sesión mientras navega. Se abre con `session_start()` y los datos quedan en `$_SESSION`.

## Señalando código

**`$db = new PDO(...)`**: "Es la conexión a la base de datos MySQL."

**`$db->query('SELECT * FROM productos WHERE activo = 1 ...')`**: "Trae de la base las yerbas que están visibles."

**`foreach ($productos as $p)`**: "Recorre las yerbas y arma una tarjeta por cada una."

**`whatsapp($mensaje)`**: "Arma el enlace que abre WhatsApp con el pedido ya escrito."

**`h($p['nombre'])`**: "Muestra el nombre escapado, para que nadie pueda meter código en la página."

**`password_hash($contrasena, PASSWORD_DEFAULT)`**: "Encripta la contraseña antes de guardarla."

**`password_verify(...)`**: "Compara la contraseña que escribió el usuario con la que está guardada encriptada."

**`$db->prepare('... WHERE email = ?')`**: "Es una consulta preparada: el dato va aparte y no se puede mezclar con el SQL."

**`es_admin()`**: "Dice si el usuario que inició sesión es el dueño de ASHAB."

**`if (!es_admin()) { header('Location: login.php'); exit; }`**: "Protege el panel: si no sos admin, te manda al login."

**`session_regenerate_id(true)`**: "Cambia el número de sesión al entrar, para que nadie pueda usar uno robado."

## Base de datos

**¿Por qué dos tablas sin relación?**
Porque los pedidos no se guardan: se arreglan por WhatsApp. Las yerbas y los usuarios no dependen entre sí.

**¿Qué es la clave primaria?**
El `id`: identifica cada fila, no se repite y MySQL lo numera solo con `AUTO_INCREMENT`.

**¿Por qué el email es UNIQUE?**
Para que no haya dos cuentas con el mismo email: MySQL rechaza el segundo registro.

**¿Por qué DECIMAL para los precios?**
Guarda los centavos exactos; FLOAT puede redondear mal.

**¿Cómo cambia el dueño un precio?**
Inicia sesión con su email, entra a Administrar, cambia el precio y toca Guardar. También se puede desde phpMyAdmin.

## Seguridad

**¿Te pueden hacer inyección SQL?**
No: todas las consultas que llevan datos del usuario son preparadas.

**¿Qué es XSS y cómo lo evitás?**
Meter código en una página. Todo lo que viene de la base pasa por `h()`.

**¿Dónde se guardan las contraseñas?**
En la tabla `usuarios`, encriptadas con `password_hash`. Nadie puede leerlas, ni el dueño.

**¿Por qué el mismo mensaje si falla el email o la contraseña?**
Para no darle pistas a alguien que intenta adivinar cuentas.

**¿Cómo sabe el sitio quién es admin?**
Por el campo `rol` de la tabla `usuarios`. Al iniciar sesión se guarda en `$_SESSION` y `es_admin()` lo revisa.
