# 🧉 Berasoft S.R.L. + ASHAB

**Berasoft S.R.L.** es una empresa (simulada) que hace sitios web para comercios y profesionales. Su cliente es **ASHAB**, una marca de yerba mate argentina que vende al público y por mayor. Le hicimos un sitio con el catálogo de yerbas leído de **MySQL**, un botón de **WhatsApp** en cada yerba para pedir, cuentas de clientes y un **panel de administración** para el dueño.

> **Elevator pitch:** ASHAB muestra sus yerbas con el precio al público y por mayor siempre actualizados, y cada cliente hace su pedido por WhatsApp con un toque; el dueño cambia precios y stock desde un panel, sin tocar código.

![Productos de ASHAB](docs/img/02-ashab-productos.jpg)

## Integrante

| Nombre | GitHub | Rol |
|---|---|---|
| Juan Cruz Ceresani | [@Gambeta-latorre](https://github.com/Gambeta-latorre) | Socio de Berasoft: análisis, diseño, desarrollo, pruebas y documentación |

**Escuela:** E.E.S.T. N°4 Berazategui — **Curso:** 7°2 — **Proyecto final:** Tecnicatura en Programación · Simulación de empresa

## Tecnologías

- **Backend:** PHP 8, sin frameworks.
- **Base de datos:** MySQL (XAMPP) con PDO y consultas preparadas.
- **Frontend:** HTML y CSS, **sin JavaScript** (el menú del celular se abre con un checkbox de CSS).
- **Inicio de sesión:** sesiones de PHP y contraseñas encriptadas con `password_hash` / `password_verify`.
- **Pedidos y consultas:** enlaces de WhatsApp (`wa.me`) con el mensaje ya escrito.

## Cómo instalar y correr (XAMPP)

1. Abrir **XAMPP** y darle **Start** a **Apache** y **MySQL**.
2. Copiar las carpetas `ashab` y `berasoft` dentro de `C:\xampp\htdocs\`.
3. Entrar a <http://localhost/phpmyadmin> → **Importar** → elegir `ashab\database.sql` → **Importar**.
4. Abrir <http://localhost/ashab/> y <http://localhost/berasoft/>.

| Cuenta | Email | Contraseña |
|---|---|---|
| Cliente de prueba (ASHAB) | `demo@ashab.com` | `ashab123` |
| Administrador (ASHAB) | registrarse con `juancruzceresani@gmail.com` | la que elija al registrarse |
| Socio (Berasoft) | `juancruzceresani@gmail.com` | `berasoft2026` |

## Arquitectura

```
ashab/ (sitio de ASHAB)
  index.php            inicio: portada y yerbas
  productos.php        catálogo con precios, stock y botón de WhatsApp
  contacto.php         WhatsApp, horario y email
  registro.php         crear cuenta (con el email del dueño queda como admin)
  login.php            iniciar sesión
  salir.php            cerrar sesión
  admin.php            panel del dueño: yerbas, stock y usuarios
  inc/config.php       abre la sesión, datos del negocio y funciones comunes
  inc/conexion.php     conexión PDO a MySQL
  inc/cabecera.php     <head> y menú (se repite en todas las páginas)
  inc/pie.php          pie y botón flotante de WhatsApp
  css/estilos.css      diseño y reglas para el celular
  database.sql         crea la base ashab con sus tablas y datos

berasoft/ (web de Berasoft)
  index.php · servicios.php · trabajos.php · nosotros.php · contacto.php
  login.php · panel.php · salir.php     panel del socio
  inc/datos.php        datos de la empresa, servicios y cuenta del socio
```

Recorrido de una visita: `navegador → página .php → inc/config.php + inc/conexion.php → consulta a MySQL → HTML de vuelta`.

### Base de datos (`ashab`)

- `productos` (id, nombre, descripcion, presentacion, precio_publico, precio_mayorista_kg, stock, activo)
- `usuarios` (id, nombre, email **único**, contrasena como hash, rol `cliente`/`admin`, fecha_registro)

Las dos tablas son independientes: los pedidos no se guardan porque se cierran por WhatsApp.

## Rutas

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/ashab/` | Inicio con las yerbas de MySQL |
| GET | `/ashab/productos.php` | Catálogo con precio al público, por mayor, stock y botón de WhatsApp |
| GET | `/ashab/contacto.php` | WhatsApp, horario y email |
| GET · POST | `/ashab/registro.php` | Crear cuenta (valida datos; email repetido → aviso) |
| GET · POST | `/ashab/login.php` | Iniciar sesión (el admin va a su panel) |
| GET | `/ashab/salir.php` | Cerrar sesión |
| GET · POST | `/ashab/admin.php` | Panel del administrador (sin rol admin → login) |
| GET | `/berasoft/` · `servicios.php` · `trabajos.php` · `nosotros.php` · `contacto.php` | Web de la consultora |
| GET · POST | `/berasoft/login.php` → `panel.php` | Panel del socio |

## Documentos → dónde están

| Documento | Dónde |
|---|---|
| Informe Scrum (LibreOffice) | [`docs/scrum/Informe_Scrum_Berasoft_ASHAB.odt`](docs/scrum/Informe_Scrum_Berasoft_ASHAB.odt) y [PDF](docs/scrum/Informe_Scrum_Berasoft_ASHAB.pdf) |
| Contenido para el tablero de Leantime (metas, sprints, historias, tareas) | [`docs/scrum/Leantime_carga.md`](docs/scrum/Leantime_carga.md) |
| Carpeta física (PDF para imprimir) | [`docs/Carpeta_Proyecto_Final_Berasoft_ASHAB.pdf`](docs/Carpeta_Proyecto_Final_Berasoft_ASHAB.pdf) |
| Presentación final | [`presentacion/Presentacion_Final_ASHAB.pdf`](presentacion/Presentacion_Final_ASHAB.pdf) y [`.pptx`](presentacion/Presentacion_Final_ASHAB.pptx) |
| Presentación completa (con anexos de DFD) | [`presentacion/Presentacion_ASHAB_Berasoft.pptx`](presentacion/Presentacion_ASHAB_Berasoft.pptx) |
| Carpeta de defensa (código comentado) | [`presentacion/Carpeta_de_Defensa_ASHAB.pdf`](presentacion/Carpeta_de_Defensa_ASHAB.pdf) |
| Código explicado para estudiar | [`presentacion/codigo-explicado/`](presentacion/codigo-explicado) |
| Diagramas (DFD, casos de uso, DER, arquitectura, sitemap) | [`docs/diagramas.md`](docs/diagramas.md) y [`docs/diagramas/`](docs/diagramas) |
| Capturas de pantalla | [`docs/img/`](docs/img) |
| Logos | [`docs/logo/`](docs/logo) |
| Bocetos de la web de Berasoft | [`docs/bocetos/`](docs/bocetos) |

## Capturas

| Inicio | Panel del dueño | Web de Berasoft |
|---|---|---|
| ![](docs/img/01-ashab-inicio.jpg) | ![](docs/img/06-ashab-admin.jpg) | ![](docs/img/08-bera-inicio.jpg) |
