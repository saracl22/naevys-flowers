<?php

require_once __DIR__ . '/../config/helpers.php';

function store_uploaded_image(array $file, string $subdir): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('Error al subir el archivo.');
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        throw new InvalidArgumentException('Carga de archivo no válida.');
    }
    if ($file['size'] > UPLOAD_MAX_BYTES) {
        throw new InvalidArgumentException('La imagen supera el tamaño máximo permitido.');
    }

    $info = new finfo(FILEINFO_MIME_TYPE);
    $mime = $info->file($file['tmp_name']) ?: '';
    if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
        throw new InvalidArgumentException('Tipo de imagen no permitido. Usa JPG, PNG o WEBP.');
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXT, true)) {
        throw new InvalidArgumentException('Extensión de imagen no permitida.');
    }

    $dimensions = @getimagesize($file['tmp_name']);
    if ($dimensions === false) {
        throw new InvalidArgumentException('El archivo no es una imagen válida.');
    }

    $targetDir = rtrim(UPLOAD_DIR, '/\\') . DIRECTORY_SEPARATOR . trim($subdir, '/\\');
    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        throw new RuntimeException('No se pudo crear el directorio de subidas.');
    }

    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    $dest = $targetDir . DIRECTORY_SEPARATOR . $name;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('No se pudo guardar la imagen.');
    }

    return 'uploads/' . trim($subdir, '/\\') . '/' . $name;
}
