document.addEventListener('DOMContentLoaded', () => {
    const swStatus = document.getElementById('sw-status-text');
    const netBadge = document.getElementById('network-badge');
    const installBtn = document.getElementById('btn-install-pwa');
    let deferredPrompt = null;

    // 1. Registro del Service Worker
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register(`${BASE_URL}/sw.js`)
            .then((reg) => {
                if (swStatus) {
                    swStatus.textContent = `Activo (Scope: ${reg.scope}) — Listo para instalar en móvil y escritorio.`;
                }
            })
            .catch((err) => {
                if (swStatus) {
                    swStatus.textContent = `No registrado (${err.message}). Verifica HTTPS o localhost.`;
                }
            });
    }

    // 2. Botón de instalación PWA
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if (installBtn) installBtn.classList.remove('d-none');
    });

    if (installBtn) {
        installBtn.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            installBtn.classList.add('d-none');
        });
    }

    // 3. Monitor de conexión Online / Offline
    const updateNetworkStatus = () => {
        if (!netBadge) return;
        if (navigator.onLine) {
            netBadge.className = 'badge bg-light text-success';
            netBadge.innerHTML = '<i class="bi bi-wifi"></i> En línea';
        } else {
            netBadge.className = 'badge bg-danger text-white';
            netBadge.innerHTML = '<i class="bi bi-wifi-off"></i> Sin red (Modo Caché)';
        }
    };

    window.addEventListener('online', updateNetworkStatus);
    window.addEventListener('offline', updateNetworkStatus);
    updateNetworkStatus();
});
