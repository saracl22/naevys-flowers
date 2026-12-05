<?php
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Contacto';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $asunto = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');
    $errors = [];
    if ($nombre === '') $errors[] = 'El nombre es obligatorio.';
    if ($correo === '') $errors[] = 'El correo es obligatorio.';
    elseif (!valid_email($correo)) $errors[] = 'Correo no válido.';
    if ($asunto === '') $errors[] = 'El asunto es obligatorio.';
    if ($mensaje === '') $errors[] = 'El mensaje es obligatorio.';

    if ($errors) { foreach ($errors as $e) flash('error', $e); redirect(base_url('contacto.php')); }

    $ins = db_prepare('INSERT INTO contactos (nombre, correo, telefono, asunto, mensaje) VALUES (?,?,?,?,?)');
    $ins->bind_param('sssss', $nombre, $correo, $telefono, $asunto, $mensaje);
    $ins->execute();
    flash('success', 'Mensaje enviado correctamente.');
    redirect(base_url('contacto.php'));
}

require __DIR__ . '/../includes/header.php';
?>
<section class="section contact">
  <div class="container contact-inner">
    <div class="contact-info">
      <p class="eyebrow">Contacto</p>
      <h1 class="section-title">Hablemos</h1>
      <p class="section-subtitle">No se inventan datos: teléfono, dirección y redes son campos configurables.</p>
      <ul class="contact-details">
        <li><strong>Teléfono:</strong> <?= e(CONTACT_TELEFONO !== '' ? CONTACT_TELEFONO : '(configurable)') ?></li>
        <li><strong>Correo:</strong> <?= e(CONTACT_CORREO !== '' ? CONTACT_CORREO : '(configurable)') ?></li>
        <li><strong>Ciudad:</strong> <?= e(CONTACT_CIUDAD !== '' ? CONTACT_CIUDAD : '(configurable)') ?></li>
        <li><strong>Dirección:</strong> <?= e(CONTACT_DIRECCION !== '' ? CONTACT_DIRECCION : '(configurable)') ?></li>
      </ul>
    </div>
    <form class="contact-form" method="post" action="contacto.php" novalidate>
      <?= csrf_field() ?>
      <h3 class="form-title">Envíanos un mensaje</h3>
      <div class="form-field"><label for="nombre">Nombre completo <span class="req">*</span></label><input type="text" id="nombre" name="nombre" required></div>
      <div class="form-field"><label for="correo">Correo electrónico <span class="req">*</span></label><input type="email" id="correo" name="correo" required></div>
      <div class="form-field"><label for="telefono">Teléfono</label><input type="tel" id="telefono" name="telefono"></div>
      <div class="form-field"><label for="asunto">Asunto <span class="req">*</span></label><input type="text" id="asunto" name="asunto" required></div>
      <div class="form-field"><label for="mensaje">Mensaje <span class="req">*</span></label><textarea id="mensaje" name="mensaje" rows="4" required></textarea></div>
      <button class="btn btn-primary btn-block" type="submit">Enviar</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
