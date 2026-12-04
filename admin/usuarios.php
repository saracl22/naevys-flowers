<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$inAdmin = true;
$pageTitle = 'Usuarios';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id_usuario'] ?? 0);
    $rol = $_POST['rol'] ?? 'cliente';
    $activo = isset($_POST['activo']) ? 1 : 0;
    if (!in_array($rol, ['cliente','admin'], true)) $rol = 'cliente';
    if ($id > 0) {
        $up = db_prepare('UPDATE usuarios SET rol = ?, activo = ? WHERE id_usuario = ?');
        $up->bind_param('sii', $rol, $activo, $id); $up->execute();
        flash('success','Usuario actualizado.');
    }
    redirect(base_url('admin/usuarios.php'));
}

$usuarios = db()->query('SELECT id_usuario, nombre, apellido, correo, rol, activo, fecha_registro FROM usuarios ORDER BY id_usuario DESC')->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow"><a href="index.php">Administración</a></p><h1 class="section-title">Administrar usuarios</h1></header>
    <div class="table-wrap"><table class="data-table admin-table">
      <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Activo</th><th>Registro</th><th></th></tr></thead><tbody>
      <?php foreach ($usuarios as $u): ?><tr>
        <td><?= e($u['nombre'].' '.$u['apellido']) ?></td><td><?= e($u['correo']) ?></td>
        <td><form method="post" action="usuarios.php"><?= csrf_field() ?><input type="hidden" name="id_usuario" value="<?= (int)$u['id_usuario'] ?>">
          <select name="rol"><option value="cliente" <?= $u['rol']==='cliente'?'selected':'' ?>>cliente</option><option value="admin" <?= $u['rol']==='admin'?'selected':'' ?>>admin</option></select>
          <label class="inline"><input type="checkbox" name="activo" <?= (int)$u['activo']?'checked':'' ?>> activo</label>
          <button class="btn btn-ghost btn-sm" type="submit">Guardar</button></form></td>
        <td><?= (int)$u['activo']?'sí':'no' ?></td><td><?= e($u['fecha_registro']) ?></td><td></td></tr><?php endforeach; ?>
      </tbody></table></div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
