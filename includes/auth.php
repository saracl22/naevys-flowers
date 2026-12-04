<?php

require_once __DIR__ . '/../config/helpers.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $user = null;
    if ($user !== null) {
        return $user;
    }
    try {
        $stmt = db_prepare('SELECT id_usuario, nombre, apellido, correo, foto_perfil, rol, activo FROM usuarios WHERE id_usuario = ? LIMIT 1');
        $stmt->bind_param('i', $_SESSION['user_id']);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc() ?: null;
    } catch (Throwable $e) {
        $user = null;
    }
    if ($user === null || (int)$user['activo'] !== 1) {
        $_SESSION = [];
        $user = null;
    }
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $user = current_user();
    return $user !== null && $user['rol'] === 'admin';
}

function require_login(string $redirectTo = 'login.php'): void
{
    if (!is_logged_in()) {
        flash('warning', 'Necesitas registrarte o iniciar sesión.');
        $next = urlencode($_SERVER['REQUEST_URI'] ?? '');
        redirect(base_url($redirectTo . ($next ? '?next=' . $next : '')));
    }
}

function require_admin(): void
{
    require_login('login.php');
    if (!is_admin()) {
        http_response_code(403);
        exit('Acceso denegado: se requieren permisos de administrador.');
    }
}

function user_owns_order(int $idPedido, int $idUsuario): bool
{
    $stmt = db_prepare('SELECT COUNT(*) AS c FROM pedidos WHERE id_pedido = ? AND id_usuario = ?');
    $stmt->bind_param('ii', $idPedido, $idUsuario);
    $stmt->execute();
    return ((int)$stmt->get_result()->fetch_assoc()['c']) > 0;
}

function cart_id_for_user(int $idUsuario): int
{
    $stmt = db_prepare('SELECT id_carrito FROM carrito WHERE id_usuario = ? LIMIT 1');
    $stmt->bind_param('i', $idUsuario);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row) {
        return (int)$row['id_carrito'];
    }
    $ins = db_prepare('INSERT INTO carrito (id_usuario, fecha_creacion) VALUES (?, NOW())');
    $ins->bind_param('i', $idUsuario);
    $ins->execute();
    return (int)db()->insert_id;
}

function cart_count(int $idUsuario): int
{
    try {
        $idCarrito = cart_id_for_user($idUsuario);
        $stmt = db_prepare('SELECT COALESCE(SUM(cantidad),0) AS n FROM detalle_carrito WHERE id_carrito = ?');
        $stmt->bind_param('i', $idCarrito);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()['n'];
    } catch (Throwable $e) {
        return 0;
    }
}
