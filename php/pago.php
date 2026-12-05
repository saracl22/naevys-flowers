<?php
require_once __DIR__ . '/../includes/auth.php';

require_login('login.php');
$user = current_user();
$idUsuario = (int)$user['id_usuario'];
$pageTitle = 'Pago';

$idCarrito = cart_id_for_user($idUsuario);
$stmt = db_prepare('SELECT d.cantidad, p.id_producto, p.nombre, p.precio, p.imagen, p.stock, p.estado
        FROM detalle_carrito d JOIN productos p ON p.id_producto = d.id_producto WHERE d.id_carrito = ? ORDER BY p.nombre');
$stmt->bind_param('i', $idCarrito); $stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$subtotal = 0.0; $units = 0;
foreach ($items as $it) { $subtotal += (float)$it['precio'] * (int)$it['cantidad']; $units += (int)$it['cantidad']; }
$total = $subtotal;

if (!$items) { flash('warning','Tu carrito está vacío.'); redirect(base_url('carrito.php')); }

if (empty($_SESSION['checkout_key'])) { $_SESSION['checkout_key'] = bin2hex(random_bytes(16)); }
$checkoutKey = $_SESSION['checkout_key'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $metodo = $_POST['metodo_pago'] ?? '';
    $metodos = ['paypal','tarjeta_credito','tarjeta_debito'];
    $nombreRecibe = trim($_POST['nombre_recibe'] ?? '');
    $telefono = trim($_POST['telefono_contacto'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $depto = trim($_POST['departamento_municipio'] ?? '');
    $indicaciones = trim($_POST['indicaciones'] ?? '');
    $simular = $_POST['simular_resultado'] ?? 'aprobado';
    $errors = [];

    if (!in_array($metodo, $metodos, true)) $errors[] = 'Selecciona un método de pago.';
    if ($nombreRecibe === '') $errors[] = 'Nombre de quien recibe es obligatorio.';
    if ($telefono === '') $errors[] = 'Teléfono de contacto es obligatorio.';
    if ($direccion === '') $errors[] = 'Dirección es obligatoria.';
    if ($depto === '') $errors[] = 'Departamento o municipio es obligatorio.';

    $key = $_POST['clave_idempotencia'] ?? '';
    if (!hash_equals($checkoutKey, (string)$key)) { http_response_code(403); exit('Solicitud no válida.'); }

    if ($errors) { foreach ($errors as $e) flash('error', $e); redirect(base_url('pago.php')); }

    $dup = db_prepare('SELECT id_pedido FROM pedidos WHERE clave_idempotencia = ? LIMIT 1');
    $dup->bind_param('s', $key); $dup->execute();
    if ($existing = $dup->get_result()->fetch_assoc()) {
        redirect(base_url('confirmacion.php?id=' . (int)$existing['id_pedido']));
    }

    $aprobado = ($simular === 'aprobado');
    $estadoPago = $aprobado ? 'simulado_aprobado' : 'simulado_rechazado';
    $numero = 'NF-' . strtoupper(bin2hex(random_bytes(5)));

    try {
        $idPedido = db_transaction(function () use ($idUsuario, $idCarrito, $metodo, $estadoPago, $direccion, $nombreRecibe, $telefono, $depto, $indicaciones, $key, $numero, $aprobado) {
            $conn = db();

            $itemsStmt = $conn->prepare('SELECT d.cantidad, p.id_producto, p.precio, p.stock, p.estado FROM detalle_carrito d JOIN productos p ON p.id_producto=d.id_producto WHERE d.id_carrito = ?');
            $itemsStmt->bind_param('i', $idCarrito); $itemsStmt->execute();
            $items = $itemsStmt->get_result()->fetch_all(MYSQLI_ASSOC);
            if (!$items) throw new RuntimeException('Carrito vacío.');

            $subtotal = 0.0;
            $lines = [];
            foreach ($items as $it) {
                $pid = (int)$it['id_producto'];
                $qty = (int)$it['cantidad'];
                $lock = $conn->prepare('SELECT stock, estado FROM productos WHERE id_producto = ? FOR UPDATE');
                $lock->bind_param('i', $pid); $lock->execute();
                $p = $lock->get_result()->fetch_assoc();
                if (!$p || $p['estado'] !== 'disponible' || (int)$p['stock'] < $qty) {
                    throw new RuntimeException('Stock insuficiente para un producto.');
                }
                $precio = (float)$it['precio'];
                $lineSubtotal = $precio * $qty;
                $subtotal += $lineSubtotal;
                $lines[] = ['id_producto' => $pid, 'cantidad' => $qty, 'precio_unitario' => $precio, 'subtotal' => $lineSubtotal];
            }
            $total = $subtotal;

            $ins = $conn->prepare('INSERT INTO pedidos (id_usuario, numero_pedido, subtotal, total, metodo_pago, estado_pago, estado_pedido, direccion_entrega, nombre_recibe, telefono_contacto, departamento_municipio, indicaciones, clave_idempotencia) VALUES (?,?,?,?,?,?,\'Pedido recibido\',?,?,?,?,?,?)');
            $direccionFull = $direccion . ', ' . $depto;
            $ins->bind_param('isddssssssss', $idUsuario, $numero, $subtotal, $total, $metodo, $estadoPago, $direccionFull, $nombreRecibe, $telefono, $depto, $indicaciones, $key);
            $ins->execute();
            $idPedido = (int)$conn->insert_id;

            $det = $conn->prepare('INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario, subtotal) VALUES (?,?,?,?,?)');
            $stk = $conn->prepare('UPDATE productos SET stock = stock - ? WHERE id_producto = ?');
            foreach ($lines as $l) {
                $det->bind_param('iiidd', $idPedido, $l['id_producto'], $l['cantidad'], $l['precio_unitario'], $l['subtotal']); $det->execute();
                if ($aprobado) { $stk->bind_param('ii', $l['cantidad'], $l['id_producto']); $stk->execute(); }
            }

            $referencia = 'SIM-' . strtoupper(bin2hex(random_bytes(4)));
            $pago = $conn->prepare('INSERT INTO pagos (id_pedido, metodo, referencia, monto, estado, fecha_pago) VALUES (?,?,?,?,?,NOW())');
            $estadoPagoStr = $aprobado ? 'simulado_aprobado' : 'simulado_rechazado';
            $pago->bind_param('issds', $idPedido, $metodo, $referencia, $total, $estadoPagoStr); $pago->execute();

            $seg = $conn->prepare('INSERT INTO seguimiento (id_pedido, estado, descripcion, fecha_actualizacion, registrado_por) VALUES (?, \'Pedido recibido\', ?, NOW(), NULL)');
            $desc = $aprobado ? 'Pedido recibido. Pago simulado aprobado.' : 'Pedido recibido. Pago simulado rechazado.';
            $seg->bind_param('is', $idPedido, $desc); $seg->execute();

            if ($aprobado) { $clr = $conn->prepare('DELETE FROM detalle_carrito WHERE id_carrito = ?'); $clr->bind_param('i', $idCarrito); $clr->execute(); }

            return $idPedido;
        });

        unset($_SESSION['checkout_key']);
        redirect(base_url('confirmacion.php?id=' . (int)$idPedido));
    } catch (Throwable $e) {
        flash('error', 'No se pudo procesar el pago simulado: ' . $e->getMessage());
        redirect(base_url('pago.php'));
    }
}

require __DIR__ . '/../includes/header.php';
?>
<section class="section">
  <div class="container">
    <header class="section-header"><p class="eyebrow">Pago</p><h1 class="section-title">Finalizar compra</h1><p class="section-subtitle">Simulación académica. No se realizan cobros reales ni se guardan datos bancarios.</p></header>

    <div class="checkout-layout">
      <form class="form-card" method="post" action="pago.php">
        <?= csrf_field() ?>
        <input type="hidden" name="clave_idempotencia" value="<?= e($checkoutKey) ?>">

        <h3 class="form-title">Resumen de productos</h3>
        <ul class="checkout-summary">
          <?php foreach ($items as $it): ?>
          <li>
            <?php if (!empty($it['imagen'])): ?><img src="<?= e(asset($it['imagen'])) ?>" alt=""><?php endif; ?>
            <span><?= e($it['nombre']) ?></span>
            <span>×<?= (int)$it['cantidad'] ?></span>
            <span><?= e(money((float)$it['precio'])) ?></span>
            <strong><?= e(money((float)$it['precio'] * (int)$it['cantidad'])) ?></strong>
          </li>
          <?php endforeach; ?>
        </ul>
        <p>Artículos: <strong><?= $units ?></strong></p>
        <p>Subtotal: <strong><?= e(money($subtotal)) ?></strong></p>
        <p class="cart-total">Total: <strong><?= e(money($total)) ?></strong></p>

        <h3 class="form-title">Datos del cliente</h3>
        <div class="form-field"><label for="nombre_recibe">Nombre de quien recibe <span class="req">*</span></label><input type="text" id="nombre_recibe" name="nombre_recibe" value="<?= e($user['nombre'].' '.$user['apellido']) ?>" required></div>
        <div class="form-field"><label for="telefono_contacto">Teléfono de contacto <span class="req">*</span></label><input type="tel" id="telefono_contacto" name="telefono_contacto" required></div>

        <h3 class="form-title">Datos de entrega</h3>
        <div class="form-field"><label for="direccion">Dirección <span class="req">*</span></label><input type="text" id="direccion" name="direccion" required></div>
        <div class="form-field"><label for="departamento_municipio">Departamento o municipio <span class="req">*</span></label><input type="text" id="departamento_municipio" name="departamento_municipio" required></div>
        <div class="form-field"><label for="indicaciones">Indicaciones adicionales</label><textarea id="indicaciones" name="indicaciones" rows="3"></textarea></div>

        <h3 class="form-title">Método de pago</h3>
        <div class="pay-methods">
          <label class="pay-method"><input type="radio" name="metodo_pago" value="paypal" checked> PayPal <small>(simulación)</small></label>
          <label class="pay-method"><input type="radio" name="metodo_pago" value="tarjeta_credito"> Tarjeta de crédito <small>(datos ficticios)</small></label>
          <label class="pay-method"><input type="radio" name="metodo_pago" value="tarjeta_debito"> Tarjeta de débito <small>(datos ficticios)</small></label>
        </div>
        <p class="demo-flag">Simulación: no ingreses tarjetas reales, CVV ni contraseñas bancarias. No es una transacción real de PayPal.</p>

        <h3 class="form-title">Resultado de simulación</h3>
        <div class="pay-methods">
          <label class="pay-method"><input type="radio" name="simular_resultado" value="aprobado" checked> Operación aprobada</label>
          <label class="pay-method"><input type="radio" name="simular_resultado" value="rechazado"> Operación rechazada</label>
        </div>

        <button class="btn btn-primary btn-block" type="submit">Confirmar pago (simulado)</button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
