# 1. Panorama: el viaje de una visita

ASHAB es una **aplicación web**: el cliente usa el navegador, y del otro lado hay un **servidor** (Apache con PHP, de XAMPP) que arma las páginas con los datos de una **base de datos** (MySQL).

## Qué pasa cuando alguien abre Productos

```
Navegador ──GET /ashab/productos.php──▶ Apache ejecuta productos.php
                                            │
                              require inc/config.php   (abre la sesión, datos y funciones)
                              require inc/conexion.php (se conecta a MySQL → $db)
                                            │
                              SELECT * FROM productos WHERE activo = 1 ORDER BY id
                                            │
                              foreach: una tarjeta por yerba
                                 · nombre, precios y stock (escapados con h())
                                 · botón con whatsapp($mensaje)
                                            │
          ◀────────── HTML terminado (con cabecera y pie) ──────────
```

**En una frase:** la página pide los datos a la base, arma el HTML con una tarjeta por yerba y se lo manda al navegador.

## Ejemplo con datos reales

1. El cliente abre `localhost/ashab/productos.php`.
2. La consulta trae las 4 yerbas activas, por ejemplo **ASHAB Tradicional**: $ 7.500 al público, $ 5.200 por kilo, 50 cajas.
3. El botón arma el enlace `https://wa.me/5491133486017?text=Hola%20ASHAB%2C%20quiero%20pedir%20ASHAB%20Tradicional...`
4. Si el cliente inició sesión, el mensaje agrega "Soy Almacén Demo (demo@ashab.com)".
5. Al tocar el botón se abre WhatsApp con el pedido escrito: ahí se acuerdan cantidad, pago y entrega.

## Y cuando el dueño cambia un precio

1. Inicia sesión con su email → `login.php` ve que su rol es **admin** y lo manda a `admin.php`.
2. En la ficha de la yerba cambia el precio y toca **Guardar**.
3. `admin.php` hace un `UPDATE productos ... WHERE id = ?`.
4. La próxima vez que alguien abre Productos, la consulta ya trae el precio nuevo.
