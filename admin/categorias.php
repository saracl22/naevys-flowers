<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$inAdmin = true;
$pageTitle = 'Categorías';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $accion = $_POST['accion'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $id = (int)($_POST['id_categoria'] ?? 0);

    if ($accion === 'delete' && $id > 0) {
        $c = db_prepare('SELECT COUNT(*) AS c FROM productos WHERE id_categoria = ?'); $c->bind_param('i',$id); $c->execute();
        if (((int)$c->get_result()->fetch_assoc()['c']) > 0) { flash('error','No se puede eliminar: tiene productos.'); }
        else { $d=db_prepare('DELETE FROM categorias WHERE id_categoria=?'); $d->bind_param('i',$id); $d->execute(); flash('success','Categoría eliminada.'); }
    } elseif ($nombre !== '') {
        if ($accion === 'update' && $id > 0) { $u=db_prepare('UPDATE categorias SET nombre=?, descripcion=? WHERE id_categoria=?'); $u->bind_param('ssi',$nombre,$descripcion,$id); $u->execute(); flash('success','Categoría actualizada.'); }
        else { $ins=db_prepare('INSERT INTO categorias (nombre, descripcion) VALUES (?,?)'); $ins->bind_param('ss',$nombre,$descripcion); $ins->execute(); flash('success','Categoría creada.'); }
    } else { flash('error','El nombre es obligatorio.'); }
    redirect(base_url('admin/categorias.php'));
}

$cats = db()->query('SELECT * FROM categorias ORDER BY nombre')->fetch_all(MYSQLI_ASSOC);
$editar = null;
if (isset($_GET['editar'])) { $id=(int)$_GET['editar']; $s=db_prepare('SELECT * FROM categorias WHERE id_categoria=? LIMIT 1'); $s->bind_param('i',$id); $s->execute(); $editar=$s->get_result()->fetch_assoc(); }

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow"><a href="index.php">Administración</a></p><h1 class="section-title">Administrar categorías</h1></header>
    <form class="form-card" method="post" action="categorias.php">
      <?= csrf_field() ?><input type="hidden" name="accion" value="<?= $editar?'update':'create' ?>"><input type="hidden" name="id_categoria" value="<?= (int)($editar['id_categoria']??0) ?>">
      <div class="form-field"><label for="nombre">Nombre</label><input type="text" id="nombre" name="nombre" value="<?= e($editar['nombre']??'') ?>" required></div>
      <div class="form-field"><label for="descripcion">Descripción</label><textarea id="descripcion" name="descripcion" rows="2"><?= e($editar['descripcion']??'') ?></textarea></div>
      <button class="btn btn-primary" type="submit"><?= $editar?'Guardar':'Crear' ?></button><a class="btn btn-ghost" href="categorias.php">Cancelar</a>
    </form>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Nombre</th><th>Descripción</th><th></th></tr></thead><tbody>
      <?php foreach ($cats as $c): ?><tr><td><?= e($c['nombre']) ?></td><td><?= e($c['descripcion']??'') ?></td><td>
        <a class="btn btn-ghost btn-sm" href="categorias.php?editar=<?= (int)$c['id_categoria'] ?>">Editar</a>
        <form method="post" action="categorias.php" style="display:inline" onsubmit="return confirm('¿Eliminar categoría?')"><?= csrf_field() ?><input type="hidden" name="accion" value="delete"><input type="hidden" name="id_categoria" value="<?= (int)$c['id_categoria'] ?>"><button class="btn btn-ghost btn-sm" type="submit">Eliminar</button></form>
      </td></tr><?php endforeach; ?>
    </tbody></table></div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
