# Carga del tablero de Leantime — Berasoft S.R.L. + ASHAB — Sitio web de yerba mate

Todo lo que hay que cargar en el proyecto de Leantime (el que hoy se llama «My Project»), sección por sección. Datos tomados del repositorio.

## 1. Proyecto (Configuración del proyecto)

- **Nombre:** Berasoft S.R.L. + ASHAB — Sitio web de yerba mate
- **Fechas:** 05/10/2026 al 13/12/2026
- **Repositorio:** https://github.com/Gambeta-latorre/proyecto-consultora
- **Materia de origen:** Proyecto final 7°2 · Tecnicatura en Programación · Simulación de empresa (E.E.S.T. N°4 Berazategui)
- **Descripción:** Berasoft S.R.L. es una empresa simulada que desarrolla sitios web para comercios y profesionales. Su cliente es ASHAB, una marca de yerba mate argentina que vende al público y por mayor. El proyecto es el sitio web de ASHAB: catálogo de yerbas leído de MySQL con precio al público, precio por mayor y stock; un botón de WhatsApp en cada yerba para pedir con el mensaje ya escrito; registro e inicio de sesión de clientes; y un panel de administración para el dueño (precios, stock, yerbas y usuarios). También incluye la web institucional de Berasoft con el panel del socio. Hecho con HTML, CSS, PHP 8 y MySQL (XAMPP), sin JavaScript.

## 2. Equipo y roles

| Rol | Quién | Responsabilidad |
|---|---|---|
| Product Owner | Juan Cruz Ceresani | Representa al cliente (ASHAB): define las historias de usuario, las prioriza en el Product Backlog y acepta lo terminado según los criterios de aceptación. |
| Scrum Master | Juan Cruz Ceresani | Cuida que se respete Scrum: arma la planificación de cada sprint, mantiene el tablero de Leantime al día y resuelve lo que traba el avance. |
| Equipo de desarrollo | Juan Cruz Ceresani | Diseña, programa (PHP, MySQL, HTML y CSS), prueba y documenta cada incremento. |
| Tech Lead (rol interno) | Juan Cruz Ceresani | Decide la tecnología y la estructura del código: PHP sin frameworks, MySQL con PDO, sin JavaScript, para que el código sea corto y defendible. |
| Cliente / interesado | ASHAB (dueño de la marca, ficticio) | Usa el sitio y el panel de administración. Sus pedidos de cambio entran como historias nuevas al backlog. |

## 3. Metas (Goals) y objetivos

- **Objetivo general:** Entregarle a ASHAB un sitio web propio donde los clientes vean las yerbas y los precios siempre actualizados y hagan su pedido por WhatsApp con un toque, y donde el dueño administre el catálogo sin tocar código.
- **Objetivo de aprendizaje:** Aplicar Scrum en un proyecto real de otra materia, con historias de usuario, sprints planificados y el tablero de Leantime actualizado.

| Meta | Descripción | Estado |
|---|---|---|
| M1 | Catálogo de 4 yerbas leído de MySQL con precio al público, precio por mayor y stock. | Cumplida (Sprint 3 y 4) |
| M2 | Pedido por WhatsApp con el mensaje ya escrito desde cada yerba y botón flotante en todas las páginas. | Cumplida (Sprint 3) |
| M3 | Registro e inicio de sesión con contraseñas encriptadas guardadas en MySQL. | Cumplida (Sprint 3) |
| M4 | Panel de administración para el dueño: precios, stock, yerbas y usuarios. | Cumplida (Sprint 4) |
| M5 | Diseño adaptado a computadora y celular, sin JavaScript. | Cumplida (Sprint 3) |
| M6 | 33 pruebas de aceptación aprobadas sobre XAMPP (PHP 8.3 y MariaDB 10.11). | Cumplida (Sprint 4) |
| M7 | Carpeta técnica, presentación, carpeta de defensa e informe Scrum entregados. | En curso (Sprint 5) |

**Estrategias**

- Sprints de dos semanas, con un objetivo claro por sprint y un incremento que funcione al cerrarlo.
- Historias de usuario con el formato «Como… quiero… para…», criterios de aceptación y tareas con subtareas.
- Priorizar primero lo que ve el cliente (catálogo y WhatsApp) y después lo administrativo (cuentas y panel).
- Tecnología simple y conocida (PHP, MySQL, HTML y CSS en XAMPP) para que el código sea corto y fácil de defender.
- Cada cambio se guarda en GitHub con un commit que explica qué se hizo; el historial sirve como registro del avance.
- Probar cada historia contra sus criterios de aceptación antes de darla por terminada.
- Cuando algo complica la defensa o no aporta valor al cliente, se simplifica (por ejemplo, se quitó el login con Google y la publicación en Vercel).

## 4. Hitos (Milestones)

| Hito | Fecha | Estado |
|---|---|---|
| Primera versión publicada | 08/10/2026 | Terminado |
| ASHAB confirmado como cliente | 03/11/2026 | Terminado |
| Sitio simplificado (catálogo + WhatsApp) | 14/11/2026 | Terminado |
| Registro e inicio de sesión | 16/11/2026 | Terminado |
| Panel de administración y stock | 29/11/2026 | Terminado |
| Repositorio ordenado para la entrega | 01/12/2026 | Terminado |
| Entrega del informe Scrum | 13/12/2026 | Planificado |

## 5. Sprints

| Sprint | Fechas | Objetivo | Estado | Historias |
|---|---|---|---|---|
| Sprint 1 | 05/10/2026 al 18/10/2026 | Primera versión del proyecto | Terminado | HU-01, HU-02, HU-03 |
| Sprint 2 | 19/10/2026 al 08/11/2026 | Nueva identidad y ASHAB como cliente | Terminado | HU-04 |
| Sprint 3 | 09/11/2026 al 22/11/2026 | Sitio simple y defendible, con cuentas | Terminado | HU-05, HU-06, HU-07, HU-08, HU-09, HU-10 |
| Sprint 4 | 23/11/2026 al 06/12/2026 | Administración, pruebas y orden del repositorio | Terminado | HU-11, HU-12, HU-13, HU-14, HU-15 |
| Sprint 5 | 07/12/2026 al 13/12/2026 | Entrega final | Planificado | HU-16 |

**Criterios para organizar cada sprint**

- **Duración:** Dos semanas por sprint. El Sprint 2 duró tres porque incluyó semanas sin avance.
- **Objetivo del sprint:** Cada sprint tiene una meta que se puede mostrar funcionando al final (un incremento).
- **Prioridad:** Primero lo que aporta valor directo al cliente de ASHAB; después lo administrativo; al final la documentación de entrega.
- **Tamaño:** Historias estimadas en puntos (1, 2, 3, 5, 8). Se cargan en el sprint solo las que entran en unas 30–35 horas de trabajo.
- **Definición de terminado:** Código en GitHub, probado en XAMPP contra los criterios de aceptación y documentado en la carpeta.
- **Dependencias:** Primero la base de datos y la conexión; después las páginas que las usan; después el login y por último el panel de administración.
- **Revisión y retrospectiva:** Al cerrar cada sprint se revisa lo terminado y se anota qué trabó el avance para corregirlo en el siguiente.

## 6. Historias de usuario, tareas y subtareas

Tipo «Historia» en Leantime; cada tarea como To-Do hija y cada subtarea como subtarea. Responsable de todas: Juan Cruz Ceresani.

### HU-01 · Identidad de Berasoft

- **Sprint:** 1 · **Puntos:** 3 · **Estado:** Terminada
- **Historia:** Como socio de Berasoft quiero un logo, una paleta y una tipografía propias para que la empresa se reconozca en sus sitios y documentos.
- **Criterios de aceptación:**
  - El logo existe en SVG y PNG.
  - Los colores están definidos como variables CSS.
- **Tareas:**
  - [x] Diseñar el logo
    - [x] Bocetar el monograma BS
    - [x] Exportar SVG y PNG
  - [x] Definir paleta y letra
    - [x] Elegir grafito y celeste
    - [x] Cargar Montserrat en el sitio

### HU-02 · Relevamiento con el cliente

- **Sprint:** 1 · **Puntos:** 3 · **Estado:** Terminada
- **Historia:** Como Product Owner quiero conocer cómo vende ASHAB para escribir las historias de usuario y los requisitos.
- **Criterios de aceptación:**
  - Hay lista de actores y requisitos funcionales y no funcionales.
- **Tareas:**
  - [x] Entrevistar al cliente
    - [x] Preguntar cómo recibe los pedidos
    - [x] Anotar los problemas
  - [x] Escribir requisitos
    - [x] Requisitos funcionales
    - [x] Requisitos no funcionales
    - [x] Actores

### HU-03 · Diagramas del sistema

- **Sprint:** 1 · **Puntos:** 5 · **Estado:** Terminada
- **Historia:** Como equipo quiero los diagramas (contexto, DFD, DER, casos de uso) para tener claro el sistema antes de programar.
- **Criterios de aceptación:**
  - Los diagramas están en docs/diagramas y en la carpeta.
- **Tareas:**
  - [x] DFD de la consultora
    - [x] Nivel 0
    - [x] Nueve DFD de nivel 1
  - [x] Diagramas de ASHAB
    - [x] Contexto y nivel 1
    - [x] DER
    - [x] Casos de uso
    - [x] Sitemap y arquitectura

### HU-04 · Web institucional de Berasoft

- **Sprint:** 2 · **Puntos:** 5 · **Estado:** Terminada
- **Historia:** Como visitante quiero ver quién es Berasoft, sus servicios y sus trabajos para decidir si la contrato.
- **Criterios de aceptación:**
  - Cinco páginas: Inicio, Servicios, Trabajos, Nosotros y Contacto.
  - Cada servicio tiene un botón de WhatsApp.
- **Tareas:**
  - [x] Bocetos de las 5 páginas
    - [x] Escritorio
    - [x] Celular
  - [x] Programar las páginas
    - [x] Cabecera y pie comunes
    - [x] Servicios desde inc/datos.php
    - [x] Botones de WhatsApp

### HU-05 · Ver las yerbas y sus precios

- **Sprint:** 3 · **Puntos:** 5 · **Estado:** Terminada
- **Historia:** Como cliente de ASHAB quiero ver las yerbas con su precio al público, por mayor y su stock para elegir qué comprar.
- **Criterios de aceptación:**
  - Las yerbas salen de MySQL.
  - Se ven el precio al público, el precio por mayor y el stock.
  - Con stock 0 aparece «Sin stock por ahora».
- **Tareas:**
  - [x] Base de datos
    - [x] Crear database.sql con la tabla productos
    - [x] Cargar las 4 yerbas
  - [x] Conexión
    - [x] inc/conexion.php con PDO
    - [x] Aviso si MySQL está apagado
  - [x] Páginas
    - [x] Inicio con las yerbas
    - [x] Productos con las tarjetas

### HU-06 · Pedir por WhatsApp

- **Sprint:** 3 · **Puntos:** 3 · **Estado:** Terminada
- **Historia:** Como cliente quiero tocar un botón y que se abra WhatsApp con el pedido escrito para no tener que escribir todo.
- **Criterios de aceptación:**
  - El mensaje lleva el nombre y la presentación de la yerba.
  - Hay un botón flotante en todas las páginas.
- **Tareas:**
  - [x] Función whatsapp()
    - [x] Armar el enlace wa.me
    - [x] Codificar el texto con rawurlencode
  - [x] Botones
    - [x] Uno por yerba
    - [x] Botón flotante en el pie

### HU-07 · Usar el sitio en el celular

- **Sprint:** 3 · **Puntos:** 2 · **Estado:** Terminada
- **Historia:** Como cliente quiero usar el sitio desde el celular para pedir desde cualquier lugar.
- **Criterios de aceptación:**
  - Debajo de 860 px todo pasa a una columna.
  - El menú se abre con ☰ sin JavaScript.
- **Tareas:**
  - [x] CSS responsivo
    - [x] Regla @media
    - [x] Menú con checkbox

### HU-08 · Crear una cuenta

- **Sprint:** 3 · **Puntos:** 3 · **Estado:** Terminada
- **Historia:** Como cliente quiero crear una cuenta para que mis pedidos lleven mis datos.
- **Criterios de aceptación:**
  - Valida campos vacíos, email, largo y coincidencia de la contraseña.
  - La contraseña se guarda encriptada.
  - Email repetido muestra un aviso.
- **Tareas:**
  - [x] Tabla usuarios
    - [x] Email único
    - [x] Contraseña como hash
  - [x] registro.php
    - [x] Validaciones
    - [x] INSERT preparado con password_hash

### HU-09 · Iniciar y cerrar sesión

- **Sprint:** 3 · **Puntos:** 3 · **Estado:** Terminada
- **Historia:** Como cliente quiero entrar con mi email y contraseña para que el sitio me reconozca.
- **Criterios de aceptación:**
  - Mismo mensaje si falla el email o la contraseña.
  - Con sesión, el mensaje de WhatsApp lleva nombre y email.
- **Tareas:**
  - [x] login.php
    - [x] Buscar por email
    - [x] password_verify
    - [x] session_regenerate_id
  - [x] salir.php
    - [x] Borrar la sesión

### HU-10 · Panel del socio de Berasoft

- **Sprint:** 3 · **Puntos:** 2 · **Estado:** Terminada
- **Historia:** Como socio de Berasoft quiero entrar a un panel con mis servicios y clientes.
- **Criterios de aceptación:**
  - Sin sesión, el panel redirige al login.
- **Tareas:**
  - [x] Login del socio
    - [x] Cuenta con hash en inc/datos.php
  - [x] panel.php
    - [x] Tabla de servicios
    - [x] Tabla de clientes

### HU-11 · Administrador de ASHAB

- **Sprint:** 4 · **Puntos:** 5 · **Estado:** Terminada
- **Historia:** Como dueño de ASHAB quiero registrarme con mi email y quedar como administrador para manejar el sitio.
- **Criterios de aceptación:**
  - Con el email del dueño la cuenta queda con rol admin.
  - Un cliente no puede entrar al panel.
- **Tareas:**
  - [x] Rol en la tabla usuarios
    - [x] Campo rol cliente/admin
  - [x] es_admin()
    - [x] Proteger admin.php
    - [x] Mostrar «Administrar» en el menú

### HU-12 · Modificar yerbas y stock

- **Sprint:** 4 · **Puntos:** 5 · **Estado:** Terminada
- **Historia:** Como dueño quiero cambiar precios, stock y textos, agregar o borrar yerbas para mantener el catálogo al día sin tocar código.
- **Criterios de aceptación:**
  - Valida precios mayores que cero y stock no negativo.
  - Los cambios se ven en Productos.
- **Tareas:**
  - [x] admin.php
    - [x] Formulario por yerba (guardar y borrar)
    - [x] Formulario para agregar
    - [x] Lista de usuarios con borrar

### HU-13 · Precio por mayor para todos

- **Sprint:** 4 · **Puntos:** 1 · **Estado:** Terminada
- **Historia:** Como visitante quiero ver el precio por mayor sin crear cuenta para comparar antes de pedir.
- **Criterios de aceptación:**
  - Productos muestra los dos precios con o sin sesión.
- **Tareas:**
  - [x] Quitar la condición de sesión
    - [x] Actualizar productos.php
    - [x] Actualizar textos y pruebas

### HU-14 · Instalación simple en XAMPP

- **Sprint:** 4 · **Puntos:** 2 · **Estado:** Terminada
- **Historia:** Como profesor quiero instalar el proyecto copiando dos carpetas e importando un archivo para probarlo fácil.
- **Criterios de aceptación:**
  - Se quitan los archivos de Vercel.
  - README con los pasos y las cuentas de prueba.
- **Tareas:**
  - [x] Quitar Vercel
    - [x] Borrar api/, vercel.json, inc/vercel.php
  - [x] Ordenar el repositorio
    - [x] Carpetas ashab y berasoft
    - [x] docs/ y presentacion/

### HU-15 · Pruebas de aceptación

- **Sprint:** 4 · **Puntos:** 3 · **Estado:** Terminada
- **Historia:** Como Product Owner quiero que cada historia tenga pruebas para aceptarla con seguridad.
- **Criterios de aceptación:**
  - 33 de 33 pruebas aprobadas.
- **Tareas:**
  - [x] Matriz de pruebas
    - [x] Catálogo y WhatsApp
    - [x] Registro y login
    - [x] Panel de administración

### HU-16 · Documentación de entrega

- **Sprint:** 5 · **Puntos:** 5 · **Estado:** En curso
- **Historia:** Como alumno quiero la carpeta técnica, la presentación, la carpeta de defensa y el informe Scrum para presentar el proyecto.
- **Criterios de aceptación:**
  - Informe en LibreOffice con objetivos, roles, criterios, sprints y problemas.
  - Tablero de Leantime cargado.
- **Tareas:**
  - [ ] Carpeta técnica y presentación
    - [ ] Actualizar con los últimos cambios
  - [ ] Informe Scrum
    - [ ] Redactar en LibreOffice
    - [ ] Exportar a PDF
  - [ ] Leantime
    - [ ] Cargar metas, sprints, historias y tareas

## 7. Problemas y soluciones (para la retrospectiva)

| Problema | Qué pasó | Cómo se resolvió |
|---|---|---|
| Cambios de idea y de cliente | El proyecto empezó como «Rumbo Global», pasó a «Patitas Felices» y volvió a ASHAB en una semana. | Se fijó a ASHAB como único cliente y se escribieron las historias a partir de su forma de vender. |
| Semanas sin avance | A fines de octubre no hubo commits y el Sprint 2 se estiró a tres semanas. | Se replanificó con sprints de dos semanas y un objetivo concreto en cada uno. |
| Código demasiado complejo para defender | La versión con ingreso por Google, seña del 50 % y embarcaciones era difícil de explicar. | Se simplificó a catálogo + WhatsApp y después se agregaron solo las cuentas y el panel, con código corto y comentado. |
| Publicación en Vercel | Vercel no tiene MySQL y las sesiones de PHP no son confiables ahí: había que mantener dos bases (MySQL y PostgreSQL). | Se quitaron los archivos de Vercel y el proyecto quedó solo para XAMPP, que es lo que se usa en la escuela. |
| Precio por mayor solo con sesión | Obligar a iniciar sesión para ver el precio por mayor complicaba el uso y la explicación. | El precio por mayor se muestra a todos; la cuenta sirve para que el pedido lleve los datos del cliente. |
| Documentos parecidos a los de otro grupo | La primera carpeta copiaba demasiado el formato de una carpeta de referencia. | Se rehízo con identidad propia (colores, letra, portada y redacción) manteniendo los apartados pedidos. |
| Datos que no coincidían | El número de commits y el presupuesto de los documentos quedaban viejos después de cada cambio. | Se volvieron a generar la carpeta y la presentación después de cada cambio de código. |
