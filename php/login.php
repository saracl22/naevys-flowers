<?php
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Iniciar sesión';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['contraseña'] ?? '';
    $next = $_POST['next'] ?? '';

    $user = null;
    if (valid_email($correo)) {
        $stmt = db_prepare('SELECT id_usuario, contraseña_hash, activo FROM usuarios WHERE correo = ? LIMIT 1');
        $stmt->bind_param('s', $correo);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    }

    if ($user && (int)$user['activo'] === 1 && password_verify($password, $user['contraseña_hash'])) {
        $_SESSION['user_id'] = (int)$user['id_usuario'];
        session_regenerate_id(true);
        flash('success', 'Sesión iniciada.');
        $dest = ($next !== '' && str_starts_with($next, '/')) ? $next : base_url('perfil.php');
        redirect($dest);
    }

    flash('error', 'Correo o contraseña incorrectos.');
    redirect(base_url('login.php'));
}

$next = $_GET['next'] ?? '';
require __DIR__ . '/../includes/header.php';
?>
<section class="section auth-section">
  <div class="container narrow">
    <header class="section-header">
      <p class="eyebrow">Mi cuenta</p>
      <h1 class="section-title">Iniciar sesión</h1>
    </header>
    <form class="form-card" method="post" action="login.php" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <div class="form-field">
        <label for="correo">Correo electrónico <span class="req">*</span></label>
        <input type="email" id="correo" name="correo" required autocomplete="email">
      </div>
      <div class="form-field">
        <label for="contraseña">Contraseña <span class="req">*</span></label>
        <input type="password" id="contraseña" name="contraseña" required autocomplete="current-password">
      </div>
      <button class="btn btn-primary btn-block" type="submit">Iniciar sesión</button>
      <p class="form-note"><small>¿No tienes cuenta? <a href="registro.php">Regístrate</a>.</small></p>
    </form>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
