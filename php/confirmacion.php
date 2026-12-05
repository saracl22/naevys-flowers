<?php
require_once __DIR__ . '/../includes/auth.php';

require_login('login.php');
$user = current_user();
$idUsuario = (int)$user['id_usuario'];
$id = (int)($_GET['id'] ?? 0);
$pageTitle = 'Confirmación';

if (!$id || (!is_admin() && !user_owns_order($id, $idUsuario))) { http_response_code(403); exit('Acceso denegado.'); }

$stmt = db_prepare('SELECT * FROM pedidos WHERE id_pedido = ? LIMIT 1');
$stmt->bind_param('i', $id); $stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();
if (!$pedido) { http_response_code(404); exit('Pedido no encontrado.'); }

$aprobado = in_array($pedido['estado_pago'], ['aprobado','simulado_aprobado'], true);

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container narrow">
    <div class="confirm-box">
      <p class="eyebrow">Confirmación</p>
      <h1 class="section-title"><?= $aprobado ? '¡Pago simulado aprobado!' : 'Pago simulado rechazado' ?></h1>
      <p><?= $aprobado ? 'Tu pedido fue registrado correctamente.' : 'La operación simulada fue rechazada. No se realizó ningún cobro real.' ?></p>
      <p class="order-number">Número de pedido: <strong><?= e($pedido['numero_pedido']) ?></strong></p>
      <p>Estado de pago: <strong><?= e($pedido['estado_pago']) ?></strong></p>
      <p>Estado del pedido: <strong><?= e($pedido['estado_pedido']) ?></strong></p>
      <p>Total: <strong><?= e(money((float)$pedido['total'])) ?></strong></p>
      <p class="demo-flag">Pago simulado académico · sin cobros reales.</p>
      <p>
        <a class="btn btn-primary" href="seguimiento.php?id=<?= (int)$id ?>">Seguimiento de mi pedido</a>
        <a class="btn btn-secondary" href="catalogo.php">Seguir comprando</a>
      </p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
