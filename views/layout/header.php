<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'TecnoSoluciones S.A.') ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<?php if (!empty($_SESSION['user'])): ?>
<header class="topbar">
    <div class="brand">
        <div class="brand-logo">TS</div>
        <div>
            <strong>TecnoSoluciones S.A.</strong>
            <span>Sistema de Gestión de Proyectos</span>
        </div>
    </div>
    <nav class="nav">
        <a href="<?= url('dashboard') ?>">Panel</a>
        <a href="<?= url('cliente') ?>">Clientes</a>
        <a href="<?= url('proyecto') ?>">Proyectos</a>
        <a href="<?= url('reporte', 'clientes') ?>">PDF Clientes</a>
        <a href="<?= url('reporte', 'proyectos') ?>">PDF Proyectos</a>
        <a href="<?= url('auth', 'logout') ?>" class="logout">Salir</a>
    </nav>
</header>
<?php endif; ?>

<main class="container <?= empty($_SESSION['user']) ? 'auth-container' : '' ?>">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?= e($_SESSION['flash']['type']) ?>">
            <?= e($_SESSION['flash']['message']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
