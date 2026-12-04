<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$inAdmin = true;
$pageTitle = 'Moderar reseñas';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $id = (int)($_POST['id_resena'] ?? 0);
    $estado = $_POST['estado_moderacion'] ?? 'publicada';
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'delete' && $id > 0) { $d=db_prepare('DELETE FROM reseñas WHERE id_resena=?'); $d->bind_param('i',$id); $d->execute(); flash('success','Reseña eliminada.'); }
    elseif (in_array($estado, ['publicada','oculta','pendiente'], true) && $id > 0) { $u=db_prepare('UPDATE reseñas SET estado_moderacion=? WHERE id_resena=?'); $u->bind_param('si',$estado,$id); $u->execute(); flash('success','Reseña actualizada.'); }
    redirect(base_url('admin/resenas.php'));
}

$resenas = db()->query('SELECT r.*, u.nombre, u.apellido, p.nombre AS producto_nombre FROM reseñas r JOIN usuarios u ON u.id_usuario=r.id_usuario JOIN productos p ON p.id_producto=r.id_producto ORDER BY r.fecha DESC')->fetch_all(MYSQLI_ASSOC);

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow"><a href="index.php">Administración</a></p><h1 class="section-title">Moderar reseñas</h1></header>
    <div class="table-wrap"><table class="data-table admin-table">
      <thead><tr><th>Producto</th><th>Usuario</th><th>Calif.</th><th>Comentario</th><th>Estado</th><th></th></tr></thead><tbody>
      <?php foreach ($resenas as $r): ?><tr>
        <td><?= e($r['producto_nombre']) ?></td><td><?= e($r['nombre'].' '.$r['apellido']) ?></td>
        <td><?= (int)$r['calificacion'] ?>★</td><td><?= e($r['comentario']) ?></td>
        <td><form method="post" action="resenas.php"><?= csrf_field() ?><input type="hidden" name="id_resena" value="<?= (int)$r['id_resena'] ?>">
          <select name="estado_moderacion"><?php foreach (['publicada','oculta','pendiente'] as $st): ?><option value="<?= $st ?>" <?= $r['estado_moderacion']===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?></select>
          <button class="btn btn-ghost btn-sm" type="submit">Guardar</button></form></td>
        <td><form method="post" action="resenas.php" style="display:inline" onsubmit="return confirm('¿Eliminar reseña?')"><?= csrf_field() ?><input type="hidden" name="accion" value="delete"><input type="hidden" name="id_resena" value="<?= (int)$r['id_resena'] ?>"><button class="btn btn-ghost btn-sm" type="submit">Eliminar</button></form></td></tr><?php endforeach; ?>
      </tbody></table></div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
