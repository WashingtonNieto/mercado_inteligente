<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="theme-color" content="#198754">
    <meta name="csrf-token" content="<?= htmlspecialchars(Security::getCsrfToken()) ?>">
    <title><?= htmlspecialchars($titulo ?? APP_NAME) ?> | <?= APP_NAME ?></title>

    <link rel="manifest" href="<?= BASE_URL ?>/manifest.json">
    <link rel="apple-touch-icon" href="<?= BASE_URL ?>/icons/icon-192.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/css/app.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= BASE_URL ?>/home/index">
            <i class="bi bi-cart-check-fill fs-4"></i>
            <span><?= APP_NAME ?></span>
        </a>

        <?php if (!empty($_SESSION['user_id'])): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/home/index"><i class="bi bi-house-door me-1"></i>Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/producto/index"><i class="bi bi-basket2 me-1"></i>Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/tienda/index"><i class="bi bi-shop me-1"></i>Tiendas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/categoria/index"><i class="bi bi-tags me-1"></i>Categorías</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/inventario/index"><i class="bi bi-box-seam me-1"></i>Despensa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/compra/index"><i class="bi bi-receipt-cutoff me-1"></i>Compras</a>
                    </li>                    
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/reporte/index"><i class="bi bi-bar-chart-line me-1"></i>Reportes</a>
                    </li>  
                    
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-warning" href="<?= BASE_URL ?>/gondola/index">
                            <i class="bi bi-upc-scan me-1"></i>Góndola
                        </a>
                    </li>                    

                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/tirilla/index"><i class="bi bi-receipt me-1"></i>Escanear Tirilla</a>
                    </li>


                    <?php if (($_SESSION['user_rol'] ?? '') === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>/usuario/index"><i class="bi bi-people me-1"></i>Miembros Hogar</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <span id="network-badge" class="badge bg-light text-success d-none d-xl-inline-block">
                        <i class="bi bi-wifi"></i> En línea
                    </span>

                    <button id="btn-install-pwa" class="btn btn-warning btn-sm fw-semibold d-none">
                        <i class="bi bi-download"></i> Instalar
                    </button>

                    <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center gap-1"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span><?= htmlspecialchars($_SESSION['user_nombre']) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li class="px-3 py-2 small text-muted border-bottom">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($_SESSION['nombre_hogar']) ?></div>
                                <div>ID Hogar: <strong>#<?= (int) $_SESSION['id_hogar'] ?></strong> &bull; <?= htmlspecialchars($_SESSION['user_rol']) ?></div>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger mt-1" href="<?= BASE_URL ?>/auth/logout">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>

<main class="container my-4 flex-grow-1 pb-5">
