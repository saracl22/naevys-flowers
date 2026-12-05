<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';

require_login('login.php');

$user = current_user();
$idUsuario = (int)$user['id_usuario'];
$pageTitle = 'Mi perfil';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'editar') {
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        if ($nombre === '' || $apellido === '') {
            flash('error', 'Nombre y apellido son obligatorios.');
        } elseif (!valid_email($correo)) {
            flash('error', 'Correo no válido.');
        } else {
            $dup = db_prepare('SELECT COUNT(*) AS c FROM usuarios WHERE correo = ? AND id_usuario <> ?');
            $dup->bind_param('si', $correo, $idUsuario);
            $dup->execute();
            if (((int)$dup->get_result()->fetch_assoc()['c']) > 0) {
                flash('error', 'Ese correo ya está en uso.');
            } else {
                $up = db_prepare('UPDATE usuarios SET nombre = ?, apellido = ?, correo = ? WHERE id_usuario = ?');
                $up->bind_param('sssi', $nombre, $apellido, $correo, $idUsuario);
                $up->execute();
                flash('success', 'Datos actualizados.');
            }
        }
    } elseif ($accion === 'cambiar_password') {
        $actual = $_POST['contraseña_actual'] ?? '';
        $nueva = $_POST['contraseña_nueva'] ?? '';
        $confirm = $_POST['confirmar_contraseña'] ?? '';
        $stmt = db_prepare('SELECT contraseña_hash FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $stmt->bind_param('i', $idUsuario);
        $stmt->execute();
        $hash = $stmt->get_result()->fetch_assoc()['contraseña_hash'];
        if (!password_verify($actual, $hash)) {
            flash('error', 'La contraseña actual es incorrecta.');
        } elseif (!password_is_strong($nueva)) {
            flash('error', 'La nueva contraseña debe tener al menos 8 caracteres, una letra y un número.');
        } elseif ($nueva !== $confirm) {
            flash('error', 'Las contraseñas nuevas no coinciden.');
        } else {
            $up = db_prepare('UPDATE usuarios SET contraseña_hash = ? WHERE id_usuario = ?');
            $newHash = password_hash($nueva, PASSWORD_DEFAULT);
            $up->bind_param('si', $newHash, $idUsuario);
            $up->execute();
            flash('success', 'Contraseña actualizada.');
        }
    } elseif ($accion === 'cambiar_foto') {
        try {
            $path = store_uploaded_image($_FILES['foto_perfil'], 'profile');
            if ($path === null) throw new InvalidArgumentException('Selecciona una imagen.');
            $up = db_prepare('UPDATE usuarios SET foto_perfil = ? WHERE id_usuario = ?');
            $up->bind_param('si', $path, $idUsuario);
            $up->execute();
            flash('success', 'Fotografía actualizada.');
        } catch (Throwable $ex) {
            flash('error', $ex->getMessage());
        }
    }

    redirect(base_url('perfil.php'));
}

$user = current_user();

$pedidosStmt = db_prepare('SELECT id_pedido, numero_pedido, fecha_pedido, total, metodo_pago, estado_pago, estado_pedido FROM pedidos WHERE id_usuario = ? ORDER BY fecha_pedido DESC');
$pedidosStmt->bind_param('i', $idUsuario);
$pedidosStmt->execute();
$pedidos = $pedidosStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$favStmt = db_prepare('SELECT p.id_producto, p.nombre, p.precio, p.imagen, p.estado FROM favoritos f JOIN productos p ON p.id_producto = f.id_producto WHERE f.id_usuario = ? ORDER BY f.fecha_agregado DESC');
$favStmt->bind_param('i', $idUsuario);
$favStmt->execute();
$favoritos = $favStmt->get_result()->fetch_all(MYSQLI_ASSOC);

$histStmt = db_prepare('SELECT dp.id_pedido, p.nombre, dp.cantidad, dp.precio_unitario, dp.subtotal, pe.numero_pedido, pe.fecha_pedido FROM detalle_pedido dp JOIN pedidos pe ON pe.id_pedido = dp.id_pedido JOIN productos p ON p.id_producto = dp.id_producto WHERE pe.id_usuario = ? ORDER BY pe.fecha_pedido DESC');
$histStmt->bind_param('i', $idUsuario);
$histStmt->execute();
$historial = $histStmt->get_result()->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header">
      <p class="eyebrow">Mi cuenta</p>
      <h1 class="section-title">Mi perfil</h1>
    </header>

    <div class="profile-grid">
      <div class="form-card">
        <div class="profile-head">
          <?php if (!empty($user['foto_perfil'])): ?>
            <img class="profile-photo" src="<?= e(asset($user['foto_perfil'])) ?>" alt="Fotografía de perfil">
          <?php else: ?>
            <div class="profile-photo placeholder">?</div>
          <?php endif; ?>
          <div>
            <h2><?= e($user['nombre']) ?> <?= e($user['apellido']) ?></h2>
            <p><?= e($user['correo']) ?></p>
            <?php if ($user['rol'] === 'admin'): ?><span class="badge">Administrador</span><?php endif; ?>
          </div>
        </div>

        <form method="post" action="perfil.php" enctype="multipart/form-data">
          <?= csrf_field() ?><input type="hidden" name="accion" value="cambiar_foto">
          <div class="form-field"><label for="foto_perfil">Cambiar fotografía</label><input type="file" id="foto_perfil" name="foto_perfil" accept="image/jpeg,image/png,image/webp" required></div>
          <button class="btn btn-secondary btn-sm" type="submit">Actualizar fotografía</button>
        </form>

        <hr>

        <h3 class="form-title">Editar información personal</h3>
        <form method="post" action="perfil.php">
          <?= csrf_field() ?><input type="hidden" name="accion" value="editar">
          <div class="form-field"><label for="nombre">Nombre</label><input type="text" id="nombre" name="nombre" value="<?= e($user['nombre']) ?>" required></div>
          <div class="form-field"><label for="apellido">Apellido</label><input type="text" id="apellido" name="apellido" value="<?= e($user['apellido']) ?>" required></div>
          <div class="form-field"><label for="correo">Correo electrónico</label><input type="email" id="correo" name="correo" value="<?= e($user['correo']) ?>" required></div>
          <button class="btn btn-primary btn-sm" type="submit">Guardar cambios</button>
        </form>

        <hr>

        <h3 class="form-title">Cambiar contraseña</h3>
        <form method="post" action="perfil.php">
          <?= csrf_field() ?><input type="hidden" name="accion" value="cambiar_password">
          <div class="form-field"><label for="contraseña_actual">Contraseña actual</label><input type="password" id="contraseña_actual" name="contraseña_actual" required autocomplete="current-password"></div>
          <div class="form-field"><label for="contraseña_nueva">Nueva contraseña</label><input type="password" id="contraseña_nueva" name="contraseña_nueva" required autocomplete="new-password" minlength="8"></div>
          <div class="form-field"><label for="confirmar_contraseña">Confirmar nueva contraseña</label><input type="password" id="confirmar_contraseña" name="confirmar_contraseña" required autocomplete="new-password" minlength="8"></div>
          <button class="btn btn-primary btn-sm" type="submit">Cambiar contraseña</button>
        </form>

        <hr>
        <p>
          <a class="btn btn-ghost btn-sm" href="favoritos.php">Mis favoritos</a>
          <a class="btn btn-ghost btn-sm" href="seguimiento.php">Seguimiento de mi pedido</a>
          <?php if (is_admin()): ?><a class="btn btn-ghost btn-sm" href="admin/index.php">Panel de administración</a><?php endif; ?>
          <a class="btn btn-secondary btn-sm" href="logout.php">Cerrar sesión</a>
        </p>
      </div>

      <div class="profile-sections">
        <div class="form-card">
          <h3 class="form-title">Mis pedidos</h3>
          <?php if (!$pedidos): ?><p>Aún no tienes pedidos.</p><?php else: ?>
          <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Nº</th><th>Fecha</th><th>Total</th><th>Pago</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($pedidos as $p): ?>
              <tr>
                <td><?= e($p['numero_pedido']) ?></td>
                <td><?= e($p['fecha_pedido']) ?></td>
                <td><?= e(money((float)$p['total'])) ?></td>
                <td><?= e($p['estado_pago']) ?></td>
                <td><?= e($p['estado_pedido']) ?></td>
                <td><a class="btn btn-ghost btn-sm" href="seguimiento.php?id=<?= (int)$p['id_pedido'] ?>">Seguimiento</a></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table></div>
          <?php endif; ?>
        </div>

        <div class="form-card">
          <h3 class="form-title">Mis favoritos</h3>
          <?php if (!$favoritos): ?><p>No tienes favoritos.</p><?php else: ?>
          <ul class="fav-list">
            <?php foreach ($favoritos as $f): ?>
              <li><a href="producto.php?id=<?= (int)$f['id_producto'] ?>"><?= e($f['nombre']) ?></a> — <?= e(money((float)$f['precio'])) ?></li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </div>

        <div class="form-card">
          <h3 class="form-title">Historial de compras</h3>
          <?php if (!$historial): ?><p>Sin historial todavía.</p><?php else: ?>
          <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Pedido</th><th>Producto</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($historial as $h): ?>
              <tr><td><?= e($h['numero_pedido']) ?></td><td><?= e($h['nombre']) ?></td><td><?= (int)$h['cantidad'] ?></td><td><?= e(money((float)$h['precio_unitario'])) ?></td><td><?= e(money((float)$h['subtotal'])) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
          </table></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
