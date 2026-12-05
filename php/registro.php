<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/upload.php';

$pageTitle = 'Registro';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $nombre = trim($_POST['nombre'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['contraseña'] ?? '';
    $confirm = $_POST['confirmar_contraseña'] ?? '';
    $errors = [];

    if ($nombre === '') $errors[] = 'El nombre es obligatorio.';
    if ($apellido === '') $errors[] = 'El apellido es obligatorio.';
    if ($correo === '') $errors[] = 'El correo es obligatorio.';
    elseif (!valid_email($correo)) $errors[] = 'El correo no tiene un formato válido.';
    if ($password === '') $errors[] = 'La contraseña es obligatoria.';
    elseif (!password_is_strong($password)) $errors[] = 'La contraseña debe tener al menos 8 caracteres, una letra y un número.';
    if ($password !== $confirm) $errors[] = 'Las contraseñas no coinciden.';

    $fotoPerfil = null;
    if (!$errors && isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] !== UPLOAD_ERR_NO_FILE) {
        try {
            $fotoPerfil = store_uploaded_image($_FILES['foto_perfil'], 'profile');
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }
    }

    if (!$errors) {
        $check = db_prepare('SELECT COUNT(*) AS c FROM usuarios WHERE correo = ?');
        $check->bind_param('s', $correo);
        $check->execute();
        if (((int)$check->get_result()->fetch_assoc()['c']) > 0) {
            $errors[] = 'El correo ya está registrado.';
        }
    }

    if ($errors) {
        foreach ($errors as $err) flash('error', $err);
        redirect(base_url('registro.php'));
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = db_prepare('INSERT INTO usuarios (nombre, apellido, correo, contraseña_hash, foto_perfil, rol, activo) VALUES (?, ?, ?, ?, ?, \'cliente\', 1)');
    $ins->bind_param('sssss', $nombre, $apellido, $correo, $hash, $fotoPerfil);
    $ins->execute();
    $idUsuario = (int)db()->insert_id;

    $_SESSION['user_id'] = $idUsuario;
    session_regenerate_id(true);
    flash('success', 'Cuenta creada correctamente.');
    redirect(base_url('perfil.php'));
}

require __DIR__ . '/../includes/header.php';
?>
<section class="section auth-section">
  <div class="container narrow">
    <header class="section-header">
      <p class="eyebrow">Registro</p>
      <h1 class="section-title">Crear cuenta</h1>
    </header>
    <form class="form-card" method="post" action="registro.php" enctype="multipart/form-data" novalidate>
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="form-field">
          <label for="nombre">Nombre <span class="req">*</span></label>
          <input type="text" id="nombre" name="nombre" required autocomplete="given-name">
        </div>
        <div class="form-field">
          <label for="apellido">Apellido <span class="req">*</span></label>
          <input type="text" id="apellido" name="apellido" required autocomplete="family-name">
        </div>
      </div>
      <div class="form-field">
        <label for="correo">Correo electrónico <span class="req">*</span></label>
        <input type="email" id="correo" name="correo" required autocomplete="email">
      </div>
      <div class="form-grid">
        <div class="form-field">
          <label for="contraseña">Contraseña <span class="req">*</span></label>
          <input type="password" id="contraseña" name="contraseña" required autocomplete="new-password" minlength="8">
          <small class="hint">Mínimo 8 caracteres, una letra y un número.</small>
        </div>
        <div class="form-field">
          <label for="confirmar_contraseña">Confirmar contraseña <span class="req">*</span></label>
          <input type="password" id="confirmar_contraseña" name="confirmar_contraseña" required autocomplete="new-password" minlength="8">
        </div>
      </div>
      <div class="form-field">
        <label for="foto_perfil">Fotografía de perfil (opcional)</label>
        <input type="file" id="foto_perfil" name="foto_perfil" accept="image/jpeg,image/png,image/webp">
      </div>
      <button class="btn btn-primary btn-block" type="submit">Crear cuenta</button>
      <p class="form-note"><small>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>.</small></p>
    </form>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
