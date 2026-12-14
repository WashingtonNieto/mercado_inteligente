</main>

<!-- Barra de Navegación Inferior Exclusiva Móvil (Acceso rápido con pulgar en góndola) -->
<nav class="navbar fixed-bottom bg-white border-top shadow-lg d-lg-none py-1">
    <div class="container-fluid justify-content-around text-center">
        <a href="<?= BASE_URL ?>/home/index" class="nav-link text-success small fw-semibold">
            <i class="bi bi-house-door-fill fs-5 d-block"></i>Inicio
        </a>
        <a href="#" class="nav-link text-secondary small disabled">
            <i class="bi bi-box-seam fs-5 d-block"></i>Despensa
        </a>
        <a href="#" class="nav-link text-secondary small disabled">
            <i class="bi bi-upc-scan fs-5 d-block"></i>Góndola
        </a>
        <a href="#" class="nav-link text-secondary small disabled">
            <i class="bi bi-receipt fs-5 d-block"></i>Compras
        </a>
    </div>
</nav>

<footer class="bg-white border-top py-3 mt-auto d-none d-lg-block">
    <div class="container text-center text-muted small">
        <?= APP_NAME ?> &bull; Arquitectura MVC PHP 8+ &amp; PWA Multiplataforma &bull; Versión <?= APP_VERSION ?>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>const BASE_URL = "<?= BASE_URL ?>";</script>
<script src="<?= BASE_URL ?>/js/app.js"></script>
</body>
</html>
