<?php
require_once __DIR__ . '/../includes/auth.php';

require_login('login.php');
$user = current_user();
$idUsuario = (int)$user['id_usuario'];
$pageTitle = 'Seguimiento de mi pedido';

$ESTADOS = ['Pedido recibido','Preparando pedido','Empaquetando','Pedido enviado','En camino','Entregado'];

$id = (int)($_GET['id'] ?? 0);

$pedidos = [];
if ($id > 0) {
    if (!is_admin() && !user_owns_order($id, $idUsuario)) { http_response_code(403); exit('Acceso denegado.'); }
    $stmt = db_prepare('SELECT * FROM pedidos WHERE id_pedido = ? LIMIT 1');
    $stmt->bind_param('i', $id); $stmt->execute();
    $sel = $stmt->get_result()->fetch_assoc();
    if ($sel) $pedidos = [$sel];
} else {
    $stmt = db_prepare('SELECT * FROM pedidos WHERE id_usuario = ? ORDER BY fecha_pedido DESC');
    $stmt->bind_param('i', $idUsuario); $stmt->execute();
    $pedidos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$seguimientos = [];
foreach ($pedidos as $p) {
    $s = db_prepare('SELECT * FROM seguimiento WHERE id_pedido = ? ORDER BY fecha_actualizacion ASC');
    $pid = (int)$p['id_pedido']; $s->bind_param('i', $pid); $s->execute();
    $seguimientos[$pid] = $s->get_result()->fetch_all(MYSQLI_ASSOC);
}

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow">Mi cuenta</p><h1 class="section-title">Seguimiento de mi pedido</h1></header>

    <?php if (!$pedidos): ?><p class="empty">No tienes pedidos todavía.</p><?php endif; ?>

    <?php foreach ($pedidos as $p):
        $pid = (int)$p['id_pedido'];
        $actual = $p['estado_pedido'];
        $idxActual = array_search($actual, $ESTADOS, true);
        if ($idxActual === false) $idxActual = 0;
    ?>
      <article class="order-card">
        <div class="order-head">
          <h2>Pedido <?= e($p['numero_pedido']) ?></h2>
          <span class="badge"><?= e($actual) ?></span>
        </div>
        <p>Fecha: <?= e($p['fecha_pedido']) ?> · Total: <?= e(money((float)$p['total'])) ?> · Pago: <?= e($p['estado_pago']) ?></p>

        <ol class="timeline">
          <?php foreach ($ESTADOS as $i => $estado): ?>
            <li class="<?= $i < $idxActual ? 'done' : ($i === $idxActual ? 'current' : 'pending') ?>">
              <span class="dot"></span><span class="t-label"><?= e($estado) ?></span>
            </li>
          <?php endforeach; ?>
        </ol>

        <?php $hist = $seguimientos[$pid] ?? []; ?>
        <?php if ($hist): ?>
          <h4 class="form-title">Actualizaciones</h4>
          <ul class="track-list">
            <?php foreach ($hist as $h): ?>
              <li><strong><?= e($h['estado']) ?></strong> · <?= e($h['fecha_actualizacion']) ?><?php if (!empty($h['descripcion'])): ?> — <?= e($h['descripcion']) ?><?php endif; ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <?php
        $evidencia = null; $firma = null; $fechaEntrega = null;
        foreach ($hist as $h) { if (!empty($h['evidencia_entrega'])) $evidencia = $h['evidencia_entrega']; if (!empty($h['firma_entrega'])) $firma = $h['firma_entrega']; if (!empty($h['fecha_entrega'])) $fechaEntrega = $h['fecha_entrega']; }
        ?>
        <?php if ($actual === 'Entregado' || $evidencia || $firma): ?>
          <div class="evidence">
            <h4 class="form-title">Evidencia de entrega</h4>
            <?php if (!empty($fechaEntrega ?? null)): ?><p>Fecha y hora de entrega: <?= e($fechaEntrega) ?></p><?php endif; ?>
            <div class="evidence-imgs">
              <?php if ($evidencia): ?><figure><img src="<?= e(asset($evidencia)) ?>" alt="Evidencia de entrega"><figcaption>Fotografía de evidencia</figcaption></figure><?php endif; ?>
              <?php if ($firma): ?><figure><img src="<?= e(asset($firma)) ?>" alt="Firma de recepción"><figcaption>Firma de recepción</figcaption></figure><?php endif; ?>
            </div>
            <p class="demo-flag">Visible solo para ti y el administrador. La evidencia la registra el repartidor autorizado, no el cliente.</p>
          </div>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
