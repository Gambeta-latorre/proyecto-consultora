<?php
// Panel de administración: solo para el dueño de ASHAB (rol admin).
// Desde acá modifica las yerbas (precios, stock, textos y visibilidad), agrega o borra yerbas y ve los usuarios.
require 'inc/config.php';
require 'inc/conexion.php';

if (!es_admin()) {                 // si no inició sesión como admin, no puede entrar
    header('Location: login.php');
    exit;
}
$titulo = 'Administrar';
$activa = 'Administrar';
$aviso = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    if ($accion === 'guardar' || $accion === 'agregar') {
        // Datos del formulario de una yerba
        $nombre       = trim($_POST['nombre'] ?? '');
        $descripcion  = trim($_POST['descripcion'] ?? '');
        $presentacion = trim($_POST['presentacion'] ?? '');
        $publico      = (float)($_POST['precio_publico'] ?? 0);
        $mayorista    = (float)($_POST['precio_mayorista_kg'] ?? 0);
        $stock        = (int)($_POST['stock'] ?? 0);
        $activo       = isset($_POST['activo']) ? 1 : 0;   // el checkbox solo llega si está marcado

        if ($nombre === '' || $descripcion === '' || $presentacion === '') $error = 'Completá nombre, descripción y presentación.';
        elseif ($publico <= 0 || $mayorista <= 0)                          $error = 'Los precios tienen que ser mayores que cero.';
        elseif ($stock < 0)                                                $error = 'El stock no puede ser negativo.';
        elseif ($accion === 'guardar') {
            $db->prepare('UPDATE productos SET nombre = ?, descripcion = ?, presentacion = ?, precio_publico = ?, precio_mayorista_kg = ?, stock = ?, activo = ? WHERE id = ?')
               ->execute([$nombre, $descripcion, $presentacion, $publico, $mayorista, $stock, $activo, $id]);
            $aviso = 'Cambios guardados en ' . $nombre . '.';
        } else {
            $db->prepare('INSERT INTO productos (nombre, descripcion, presentacion, precio_publico, precio_mayorista_kg, stock, activo) VALUES (?, ?, ?, ?, ?, ?, ?)')
               ->execute([$nombre, $descripcion, $presentacion, $publico, $mayorista, $stock, $activo]);
            $aviso = 'Yerba agregada: ' . $nombre . '.';
        }
    } elseif ($accion === 'borrar') {
        $db->prepare('DELETE FROM productos WHERE id = ?')->execute([$id]);
        $aviso = 'Yerba borrada.';
    } elseif ($accion === 'borrar_usuario' && $id !== (int)usuario_actual()['id']) {   // no puede borrarse a sí mismo
        $db->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
        $aviso = 'Usuario borrado.';
    }
}

$productos = $db->query('SELECT * FROM productos ORDER BY id')->fetchAll();   // todas, también las ocultas
$usuarios  = $db->query('SELECT id, nombre, email, rol, fecha_registro FROM usuarios ORDER BY id')->fetchAll();
require 'inc/cabecera.php';
?>
<div class="pagina">
  <h1>Administrar ASHAB</h1>
  <?php if ($aviso): ?><p class="aviso ok"><?= h($aviso) ?></p><?php endif; ?>
  <?php if ($error): ?><p class="aviso error"><?= h($error) ?></p><?php endif; ?>

  <h2>Yerbas y stock</h2>
  <p>Cambiá lo que quieras y tocá <b>Guardar</b>. Destildá «Visible» para ocultar una yerba sin borrarla.</p>
  <div class="grilla">
    <?php foreach ($productos as $p): ?>
      <form method="post" class="tarjeta formulario">
        <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
        <label>Nombre <input name="nombre" value="<?= h($p['nombre']) ?>" required></label>
        <label>Descripción <input name="descripcion" value="<?= h($p['descripcion']) ?>" required></label>
        <label>Presentación <input name="presentacion" value="<?= h($p['presentacion']) ?>" required></label>
        <label>Precio al público <input type="number" name="precio_publico" step="0.01" min="0" value="<?= $p['precio_publico'] ?>" required></label>
        <label>Precio por mayor (kg) <input type="number" name="precio_mayorista_kg" step="0.01" min="0" value="<?= $p['precio_mayorista_kg'] ?>" required></label>
        <label>Stock (cajas) <input type="number" name="stock" min="0" value="<?= (int)$p['stock'] ?>" required></label>
        <label class="casilla"><input type="checkbox" name="activo" <?= $p['activo'] ? 'checked' : '' ?>> Visible en la página</label>
        <p>
          <button class="boton chico" name="accion" value="guardar">Guardar</button>
          <button class="boton chico rojo" name="accion" value="borrar">Borrar</button>
        </p>
      </form>
    <?php endforeach; ?>
  </div>

  <h2>Agregar una yerba</h2>
  <form method="post" class="tarjeta formulario angosta">
    <label>Nombre <input name="nombre" required></label>
    <label>Descripción <input name="descripcion" required></label>
    <label>Presentación <input name="presentacion" placeholder="Paquete 1 kg · caja de 10 kg" required></label>
    <label>Precio al público <input type="number" name="precio_publico" step="0.01" min="0" required></label>
    <label>Precio por mayor (kg) <input type="number" name="precio_mayorista_kg" step="0.01" min="0" required></label>
    <label>Stock (cajas) <input type="number" name="stock" min="0" value="0" required></label>
    <label class="casilla"><input type="checkbox" name="activo" checked> Visible en la página</label>
    <button class="boton" name="accion" value="agregar">Agregar yerba</button>
  </form>

  <h2>Usuarios registrados</h2>
  <div class="tabla">
    <table>
      <tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Registro</th><th></th></tr>
      <?php foreach ($usuarios as $u): ?>
        <tr>
          <td><?= h($u['nombre']) ?></td>
          <td><?= h($u['email']) ?></td>
          <td><?= h($u['rol']) ?></td>
          <td><?= h($u['fecha_registro']) ?></td>
          <td>
            <?php if ((int)$u['id'] !== (int)usuario_actual()['id']): ?>
              <form method="post"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="boton chico rojo" name="accion" value="borrar_usuario">Borrar</button></form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php require 'inc/pie.php'; ?>
