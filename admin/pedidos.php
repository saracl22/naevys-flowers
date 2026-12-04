<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';
require_admin();

$inAdmin = true;
$pageTitle = 'Pedidos';
$idAdmin = (int)current_user()['id_usuario'];

$ESTADOS = ['Pedido recibido','Preparando pedido','Empaquetando','Pedido enviado','En camino','Entregado'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $idPedido = (int)($_POST['id_pedido'] ?? 0);
    if ($idPedido < 1) redirect(base_url('admin/pedidos.php'));

    $nuevoEstado = $_POST['estado_pedido'] ?? '';
    $descripcion = trim($_POST['descripcion'] ?? '');

    if (!in_array($nuevoEstado, $ESTADOS, true)) { flash('error','Estado no válido.'); redirect(base_url('admin/pedidos.php?id='.$idPedido)); }

    $evidencia = null; $firma = null;
    try {
        if (isset($_FILES['evidencia_entrega']) && $_FILES['evidencia_entrega']['error'] !== UPLOAD_ERR_NO_FILE) { $evidencia = store_uploaded_image($_FILES['evidencia_entrega'], 'evidence'); }
        if (isset($_FILES['firma_entrega']) && $_FILES['firma_entrega']['error'] !== UPLOAD_ERR_NO_FILE) { $firma = store_uploaded_image($_FILES['firma_entrega'], 'evidence'); }
    } catch (Throwable $ex) { flash('error', $ex->getMessage()); redirect(base_url('admin/pedidos.php?id='.$idPedido)); }

    $fechaEntrega = $nuevoEstado === 'Entregado' ? date('Y-m-d H:i:s') : null;

    db_transaction(function () use ($idPedido, $nuevoEstado, $descripcion, $evidencia, $firma, $fechaEntrega, $idAdmin) {
        $conn = db();
        $up = $conn->prepare('UPDATE pedidos SET estado_pedido = ? WHERE id_pedido = ?');
        $up->bind_param('si', $nuevoEstado, $idPedido); $up->execute();
        $ins = $conn->prepare('INSERT INTO seguimiento (id_pedido, estado, descripcion, fecha_actualizacion, evidencia_entrega, firma_entrega, fecha_entrega, registrado_por) VALUES (?,?,?,NOW(),?,?,?,?)');
        $ins->bind_param('isssssi', $idPedido, $nuevoEstado, $descripcion, $evidencia, $firma, $fechaEntrega, $idAdmin); $ins->execute();
        return true;
    });

    flash('success','Pedido actualizado.');
    redirect(base_url('admin/pedidos.php?id='.$idPedido));
}

$filtro = $_GET['estado'] ?? '';
$idSel = (int)($_GET['id'] ?? 0);

if ($filtro !== '' && in_array($filtro, $ESTADOS, true)) {
    $s = db_prepare('SELECT p.*, u.nombre AS cli_nombre, u.apellido AS cli_apellido, u.correo AS cli_correo FROM pedidos p JOIN usuarios u ON u.id_usuario=p.id_usuario WHERE p.estado_pedido = ? ORDER BY p.fecha_pedido DESC');
    $s->bind_param('s', $filtro); $s->execute(); $pedidos = $s->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $pedidos = db()->query('SELECT p.*, u.nombre AS cli_nombre, u.apellido AS cli_apellido, u.correo AS cli_correo FROM pedidos p JOIN usuarios u ON u.id_usuario=p.id_usuario ORDER BY p.fecha_pedido DESC')->fetch_all(MYSQLI_ASSOC);
}

$selPedido = null; $selDetalle = []; $selSeg = [];
if ($idSel > 0) {
    $s = db_prepare('SELECT p.*, u.nombre AS cli_nombre, u.apellido AS cli_apellido, u.correo AS cli_correo FROM pedidos p JOIN usuarios u ON u.id_usuario=p.id_usuario WHERE p.id_pedido=? LIMIT 1'); $s->bind_param('i',$idSel); $s->execute(); $selPedido=$s->get_result()->fetch_assoc();
    $d = db_prepare('SELECT dp.*, p.nombre FROM detalle_pedido dp JOIN productos p ON p.id_producto=dp.id_producto WHERE dp.id_pedido=?'); $d->bind_param('i',$idSel); $d->execute(); $selDetalle=$d->get_result()->fetch_all(MYSQLI_ASSOC);
    $sg = db_prepare('SELECT * FROM seguimiento WHERE id_pedido=? ORDER BY fecha_actualizacion DESC'); $sg->bind_param('i',$idSel); $sg->execute(); $selSeg=$sg->get_result()->fetch_all(MYSQLI_ASSOC);
}

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow"><a href="index.php">Administración</a></p><h1 class="section-title">Administrar pedidos</h1></header>

    <div class="filters">
      <a class="filter-btn <?= $filtro===''?'is-active':'' ?>" href="pedidos.php">Todos</a>
      <?php foreach ($ESTADOS as $st): ?><a class="filter-btn <?= $filtro===$st?'is-active':'' ?>" href="pedidos.php?estado=<?= urlencode($st) ?>"><?= e($st) ?></a><?php endforeach; ?>
    </div>

    <div class="table-wrap"><table class="data-table admin-table">
      <thead><tr><th>Nº</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Pago</th><th>Estado</th><th></th></tr></thead><tbody>
      <?php foreach ($pedidos as $p): ?><tr>
        <td><?= e($p['numero_pedido']) ?></td><td><?= e($p['cli_nombre'].' '.$p['cli_apellido']) ?><br><small><?= e($p['cli_correo']) ?></small></td>
        <td><?= e($p['fecha_pedido']) ?></td><td><?= e(money((float)$p['total'])) ?></td><td><?= e($p['estado_pago']) ?></td><td><?= e($p['estado_pedido']) ?></td>
        <td><a class="btn btn-ghost btn-sm" href="pedidos.php?id=<?= (int)$p['id_pedido'] ?>">Gestionar</a></td></tr><?php endforeach; ?>
      </tbody></table></div>

    <?php if ($selPedido): ?>
      <div class="form-card" style="margin-top:1.5rem">
        <h2 class="form-title">Pedido <?= e($selPedido['numero_pedido']) ?></h2>
        <p><strong>Cliente:</strong> <?= e($selPedido['cli_nombre'].' '.$selPedido['cli_apellido']) ?> · <?= e($selPedido['cli_correo']) ?></p>
        <p><strong>Entrega:</strong> <?= e($selPedido['nombre_recibe']) ?> · <?= e($selPedido['telefono_contacto']) ?> · <?= e($selPedido['direccion_entrega']) ?><?= $selPedido['indicaciones']?' · '.e($selPedido['indicaciones']):'' ?></p>
        <table class="data-table"><thead><tr><th>Producto</th><th>Cant.</th><th>P. unit.</th><th>Subtotal</th></tr></thead><tbody>
          <?php foreach ($selDetalle as $d): ?><tr><td><?= e($d['nombre']) ?></td><td><?= (int)$d['cantidad'] ?></td><td><?= e(money((float)$d['precio_unitario'])) ?></td><td><?= e(money((float)$d['subtotal'])) ?></td></tr><?php endforeach; ?>
        </tbody></table>

        <h3 class="form-title">Actualizar estado + avances + evidencia</h3>
        <form method="post" action="pedidos.php" enctype="multipart/form-data">
          <?= csrf_field() ?><input type="hidden" name="id_pedido" value="<?= (int)$selPedido['id_pedido'] ?>">
          <div class="form-field"><label for="estado_pedido">Estado del pedido</label><select id="estado_pedido" name="estado_pedido"><?php foreach ($ESTADOS as $st): ?><option value="<?= e($st) ?>" <?= $selPedido['estado_pedido']===$st?'selected':'' ?>><?= e($st) ?></option><?php endforeach; ?></select></div>
          <div class="form-field"><label for="descripcion">Descripción de la actualización</label><textarea id="descripcion" name="descripcion" rows="2"></textarea></div>
          <div class="form-grid">
            <div class="form-field"><label for="evidencia_entrega">Fotografía de evidencia de entrega</label><input type="file" id="evidencia_entrega" name="evidencia_entrega" accept="image/jpeg,image/png,image/webp"></div>
            <div class="form-field"><label for="firma_entrega">Fotografía de firma de recepción</label><input type="file" id="firma_entrega" name="firma_entrega" accept="image/jpeg,image/png,image/webp"></div>
          </div>
          <p class="demo-flag">Solo el administrador autorizado registra evidencia/firma. La evidencia es visible solo para el cliente dueño y el administrador. El cliente no puede modificar el estado de entrega.</p>
          <button class="btn btn-primary" type="submit">Guardar avance</button>
        </form>

        <h4 class="form-title">Historial</h4>
        <ul class="track-list"><?php foreach ($selSeg as $h): ?><li><strong><?= e($h['estado']) ?></strong> · <?= e($h['fecha_actualizacion']) ?><?= $h['descripcion']?' — '.e($h['descripcion']):'' ?><?= $h['evidencia_entrega']?' · [evidencia]':'' ?><?= $h['firma_entrega']?' · [firma]':'' ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
