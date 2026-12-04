<?php
require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? APP_NAME;
$extraHead = $extraHead ?? '';
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Naevy's Flowers: arreglos florales, ramos personalizados y regalos especiales. Detalles que florecen, emociones que perduran.">
  <meta name="theme-color" content="#8C68C5">
  <title><?= e($pageTitle) ?> | Naevy's Flowers</title>
  <link rel="icon" type="image/png" href="<?= e(asset('img/logo.png')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(asset('css/shop.css')) ?>">
  <?= $extraHead ?>
  <script>(function(){try{var t=localStorage.getItem('nf_theme');if(t==='dark'||t==='light')document.documentElement.setAttribute('data-theme',t);}catch(e){}})();</script>
</head>
<body>
<?php include __DIR__ . '/nav.php'; ?>
<main class="page-main">
<?= render_flash() ?>
