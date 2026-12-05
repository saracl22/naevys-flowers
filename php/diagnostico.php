<?php
header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/../config/config.php';

function row(string $k, string $v, bool $ok = true): void {
    echo '<tr><td>' . htmlspecialchars($k, ENT_QUOTES, 'UTF-8') . '</td><td>' . ($ok ? '✅' : '❌') . ' ' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '</td></tr>';
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Diagnóstico Naevy's Flowers</title>
<style>body{font-family:sans-serif;max-width:820px;margin:2rem auto;padding:0 1rem}table{border-collapse:collapse;width:100%}td,th{border:1px solid #ccc;padding:.5rem .8rem;text-align:left}code{background:#f1eaFB;padding:.1rem .3rem}</style></head><body>
<h1>Diagnóstico — Naevy's Flowers</h1>
<p><strong>Si ves esto con formato, PHP SÍ está ejecutándose.</strong> Esta página es solo para revisar; bórrala antes de publicar.</p>
<table><tbody>
<?php
row('PHP ejecutándose', 'PHP ' . PHP_VERSION, true);
row('mysqli disponible', extension_loaded('mysqli') ? 'sí' : 'NO — activa extensión mysqli', extension_loaded('mysqli'));
row('mbstring', extension_loaded('mbstring') ? 'sí' : 'NO', extension_loaded('mbstring'));
row('fileinfo', extension_loaded('fileinfo') ? 'sí' : 'NO', extension_loaded('fileinfo'));
row('BASE_URL', BASE_URL !== '' ? BASE_URL : '(raíz)', true);
row('DB_HOST', DB_HOST, true);
row('DB_NAME', DB_NAME, true);
row('UPLOAD_DIR', UPLOAD_DIR, is_dir(UPLOAD_DIR), );

$dbOk = false;
$detalle = '';
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    $conn->set_charset(DB_CHARSET);
    $dbOk = true;
    $tablas = ['usuarios','categorias','productos','carrito','detalle_carrito','favoritos','pedidos','detalle_pedido','pagos','reseñas','seguimiento'];
    foreach ($tablas as $t) {
        $res = $conn->query("SELECT COUNT(*) AS c FROM `" . str_replace('`','',$t) . "`");
        $n = $res ? (int)$res->fetch_assoc()['c'] : -1;
        row('tabla ' . $t, $n >= 0 ? 'existe, ' . $n . ' registros' : 'ERROR', $n >= 0);
    }
    $conn->close();
} catch (Throwable $e) {
    $detalle = $e->getMessage();
    row('Conexión MySQL', 'ERROR: ' . $detalle . ' — ¿creaste/importaste naevys_flowers? ¿DB_PASS correcta?', false);
}
row('Conexión MySQL', $dbOk ? 'OK' : 'falló', $dbOk);
?>
</tbody></table>
<h2>Qué abrir</h2>
<ul>
<li><code>http://localhost/naevys-flowers/index.php</code> (tienda PHP, NO index.html)</li>
<li><code>http://localhost/naevys-flowers/catalogo.php</code> (catálogo + estrellas + corazón + carrito)</li>
<li><code>http://localhost/naevys-flowers/carrito.php</code> · <code>perfil.php</code> · <code>login.php</code> · <code>registro.php</code> · <code>admin/</code></li>
</ul>
</body></html>
