# 5. Vistas, diseño y WhatsApp

## Cabecera y pie

`inc/cabecera.php` y `inc/pie.php` se incluyen en todas las páginas con `require`. Así el menú, el pie y el botón de WhatsApp se escriben **una sola vez**.

- La cabecera recorre el array `$menu` con `foreach` y marca con la clase `activa` la página actual.
- Si hay sesión muestra "Hola, …" y **Salir**; si el usuario es admin, también **Administrar**. Sin sesión muestra **Ingresar**.

## `h()`: mostrar texto seguro

Todo lo que viene de la base se imprime con `h()`, que usa `htmlspecialchars`. Si alguien guardara `<script>` en un nombre, se vería como texto y no se ejecutaría. Esto evita el ataque **XSS**.

## `<?= ... ?>`

Es la forma corta de `echo`: imprime un valor dentro del HTML. Ejemplo: `<?= pesos($p['precio_publico']) ?>` muestra `$ 7.500`.

## Menú del celular sin JavaScript

```html
<input type="checkbox" id="abrir-menu">
<label for="abrir-menu" class="hamburguesa">☰</label>
<nav>…</nav>
```

```css
@media (max-width: 860px) {
  nav { display: none; }
  #abrir-menu:checked ~ nav { display: flex; }
}
```

Al tocar el ☰ se marca el checkbox (que está oculto) y el CSS muestra el menú.

## Diseño responsivo

`css/estilos.css` tiene los colores en variables (`:root`) y una regla `@media (max-width: 860px)` que en el celular pone todo en una columna.

## El botón de WhatsApp

```php
function whatsapp($texto = '') {
    $enlace = 'https://wa.me/' . WHATSAPP;
    if ($texto !== '') $enlace .= '?text=' . rawurlencode($texto);
    return $enlace;
}
```

- `wa.me` es la dirección oficial de WhatsApp para abrir un chat.
- `rawurlencode` codifica el mensaje para que viaje en la dirección (un espacio pasa a `%20`).
- El botón es un enlace común: no hace falta JavaScript.
