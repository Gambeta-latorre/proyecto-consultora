# Berasoft S.R.L. + ASHAB

Proyecto final 7°2 · E.E.S.T. N°4 Berazategui · **Juan Cruz Ceresani**

**Berasoft S.R.L.** es una empresa de desarrollo web. Su cliente es **ASHAB**, una marca de yerba mate argentina que vende por menor y por mayor.
Los pedidos y consultas se hacen con un **botón de WhatsApp** que abre el chat con el mensaje ya escrito. Los dos sitios tienen **inicio de sesión**: en ASHAB los clientes se registran y quedan guardados en MySQL (XAMPP) y sus pedidos por WhatsApp llevan sus datos, y el dueño se registra con su email como administrador para manejar yerbas, stock y usuarios; en Berasoft el socio entra a su panel.
Están hechos solo con **HTML, CSS y PHP**, sin JavaScript. ASHAB usa una base **MySQL** con dos tablas: `productos` y `usuarios`.

## Cómo verlos

Los dos sitios corren en la computadora con **XAMPP** (Apache + PHP + MySQL):

| Sitio | Dirección |
|---|---|
| Berasoft S.R.L. | http://localhost/berasoft/ |
| ASHAB | http://localhost/ashab/ |

## Carpetas

| Carpeta | Qué tiene |
|---|---|
| [`01_Logo/`](01_Logo) | Logo de Berasoft (monograma BS) y logo de ASHAB |
| [`02_Diagramas/`](02_Diagramas) | DFD de la consultora (nivel 0 y 9 de nivel 1) y diagramas de ASHAB (contexto, nivel 1, casos de uso, DER, arquitectura, sitemap) en SVG |
| [`03_Bocetos/`](03_Bocetos) | Mapa de secciones y bocetos de las pantallas de la web de Berasoft |
| [`04_Web_Consultora/`](04_Web_Consultora) | Web de Berasoft (Inicio, Servicios, Trabajos, Nosotros, Contacto) |
| [`05_Web_Proyecto/`](05_Web_Proyecto) | Sitio de ASHAB: inicio, productos (desde MySQL), contacto, registro e inicio de sesión |
| [`06_Documentos/`](06_Documentos) | Carpeta técnica (PDF para imprimir), **presentación final** (`Presentacion_Final_ASHAB.pdf` y `.pptx`), presentación completa con anexos (`Presentacion_ASHAB_Berasoft.pptx`) y carpeta de defensa en PDF (`Carpeta_de_Defensa_ASHAB.pdf`: cada archivo con comentarios entre líneas y abajo sin comentarios) |

## Cómo correrlo
Las instrucciones para XAMPP están en [`05_Web_Proyecto/README.md`](05_Web_Proyecto/README.md) .
