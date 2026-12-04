<?php

define('APP_ENV', 'development');
define('APP_NAME', "Naevy's Flowers");
define('BASE_URL', '');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'naevys_flowers');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('DB_PORT', 3306);

define('APP_TIMEZONE', 'America/Bogota');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_MAX_BYTES', 3 * 1024 * 1024);
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp']);

define('CONTACT_TELEFONO', '');
define('CONTACT_CORREO', '');
define('CONTACT_CIUDAD', '');
define('CONTACT_WHATSAPP', '');
define('CONTACT_INSTAGRAM', '');
define('CONTACT_FACEBOOK', '');
define('CONTACT_DIRECCION', '');

define('CURRENCY_CODE', 'COP');
define('CURRENCY_SYMBOL', '$');

define('SIMULATED_PAYMENT', true);
