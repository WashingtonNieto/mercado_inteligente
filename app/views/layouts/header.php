<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#198754">
    <meta name="description" content="Control inteligente de mercado, comparación de precios por tienda e inventario del hogar.">
    <title><?= htmlspecialchars($titulo ?? APP_NAME) ?> | <?= APP_NAME ?></title>

    <!-- Configuración PWA -->
    <link rel="manifest" href="<?= BASE_URL ?>/manifest.json">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/icons/icon-192.png">

    <!-- Bootstrap 5.3 + Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/app.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<!-- Barra Superior (Escritorio y Móvil) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= BASE_URL ?>/home/index">
            <i class="bi bi-cart-check-fill fs-4"></i>
            <span><?= APP_NAME ?></span>
        </a>

        <div class="d-flex align-items-center gap-2">
            <!-- Indicador de conexión (Online / Offline en supermercado) -->
            <span id="network-badge" class="badge bg-light text-success">
                <i class="bi bi-wifi"></i> En línea
            </span>

            <!-- Botón de instalación PWA (aparece cuando el navegador lo permite) -->
            <button id="btn-install-pwa" class="btn btn-warning btn-sm fw-semibold d-none">
                <i class="bi bi-download"></i> Instalar App
            </button>
        </div>
    </div>
</nav>

<main class="container my-4 flex-grow-1 pb-5">
    