# Código de ASHAB y Berasoft explicado

Material para estudiar las preguntas sobre el código. Si el profe señala algo y pregunta **"¿qué hace esto?"**, la respuesta tiene que ser corta y con palabras propias.

> Ejemplo: señala `es_admin()` en `inc/config.php` → "es la función que dice si el usuario que inició sesión es el dueño de ASHAB".

El código completo, con comentarios entre líneas y abajo sin comentarios, está en [`../Carpeta_de_Defensa_ASHAB.pdf`](../Carpeta_de_Defensa_ASHAB.pdf).

## Orden para estudiar

1. [`01-panorama.md`](01-panorama.md): qué pasa desde que alguien abre Productos hasta que ve las yerbas. **Si entendés esto, entendés todo el proyecto.**
2. [`02-estructura.md`](02-estructura.md): para qué sirve cada archivo y carpeta.
3. [`03-sesiones-y-admin.md`](03-sesiones-y-admin.md): registro, inicio de sesión y panel del dueño.
4. [`04-base-de-datos.md`](04-base-de-datos.md): tablas, conexión PDO y consultas.
5. [`05-vistas-y-diseno.md`](05-vistas-y-diseno.md): cabecera, pie, CSS, menú sin JavaScript y WhatsApp.
6. [`06-archivo-por-archivo.md`](06-archivo-por-archivo.md): una línea por archivo y por función. Para repasar rápido.
7. [`07-preguntas-tipo.md`](07-preguntas-tipo.md): preguntas probables con la respuesta ideal. **Practicalas en voz alta.**

## Mapa del proyecto

```
ashab/                el sitio de ASHAB (usa MySQL)
  páginas .php        lo que ve el visitante: inicio, productos, contacto, registro, login, admin
  inc/                partes que se repiten: configuración, conexión, cabecera y pie
  css/estilos.css     el diseño
  database.sql        crea la base de datos
berasoft/             la web de Berasoft (no usa base de datos)
  inc/datos.php       datos de la empresa, servicios y cuenta del socio
```
