</main>

<script>
    const BASE_URL = '<?= BASE_URL ?>';
</script>

<!-- Footer visible en escritorio y móvil -->
<footer class="text-center text-muted small py-3 border-top bg-white mt-4">
    <div class="container">
        Mercado Inteligente &bull; Arquitectura MVC PHP 8 &bull; Washington Nieto Web
    </div>
</footer>

<!-- Espacio inferior en móvil para que la barra fija no tape el footer -->
<div class="d-lg-none" style="height: 75px;"></div>

<!-- Barra de navegación inferior fija (solo visible en móvil/tablet) -->
<nav class="navbar fixed-bottom bg-white border-top shadow-sm d-lg-none py-1">
    <div class="container-fluid d-flex justify-content-around text-center">
        <a href="<?= BASE_URL ?>/home/index" class="nav-link px-2 small text-secondary">
            <i class="bi bi-house-door-fill fs-5 d-block"></i>
            Inicio
        </a>
        <a href="<?= BASE_URL ?>/inventario/index" class="nav-link px-2 small text-secondary">
            <i class="bi bi-box-seam fs-5 d-block"></i>
            Despensa
        </a>
        <a href="<?= BASE_URL ?>/gondola/index" class="nav-link px-2 small text-success fw-bold">
            <i class="bi bi-upc-scan fs-5 d-block"></i>
            Góndola
        </a>
        <a href="<?= BASE_URL ?>/compra/index" class="nav-link px-2 small text-secondary">
            <i class="bi bi-receipt fs-5 d-block"></i>
            Compras
        </a>
    </div>
</nav>

<!-- Botón flotante para instalar la PWA en Android / iOS / Escritorio -->
<div id="pwaInstallBanner" class="position-fixed bottom-0 end-0 m-3 d-none" style="z-index: 1050;">
    <button type="button" id="btnInstalarPwa" class="btn btn-dark shadow-lg rounded-pill px-3 py-2 fw-semibold">
        <i class="bi bi-download text-warning me-1"></i> Instalar MercadoApp
    </button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Registro del Service Worker (PWA)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('<?= BASE_URL ?>/sw.js').catch(err => {
            console.warn('SW registro:', err);
        });
    });
}

// Prompt nativo de instalación PWA
let deferredPrompt = null;
const installBanner = document.getElementById('pwaInstallBanner');
const btnInstall = document.getElementById('btnInstalarPwa');

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    if (installBanner) installBanner.classList.remove('d-none');
});

if (btnInstall) {
    btnInstall.addEventListener('click', async () => {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        if (outcome === 'accepted' && installBanner) {
            installBanner.classList.add('d-none');
        }
        deferredPrompt = null;
    });
}
</script>

</body>
</html>