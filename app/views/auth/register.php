<div class="row justify-content-center py-3">
    <div class="col-12 col-sm-11 col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <h1 class="h4 fw-bold mb-1">Crear Cuenta en <?= APP_NAME ?></h1>
                    <p class="text-muted small">Configura tu perfil y tu espacio de inventario familiar</p>
                </div>

                <form action="<?= BASE_URL ?>/auth/store" method="POST">
                    <?= Security::csrfField() ?>

                    <div class="mb-3">
                        <label for="nombre" class="form-label fw-semibold">Tu nombre completo</label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                               placeholder="Ej. Washington Nieto" minlength="3" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="email"
                               placeholder="tu@correo.com" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Contraseña (mín. 8)</label>
                            <input type="password" class="form-control" id="password" name="password"
                                   minlength="8" required>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirm" class="form-label fw-semibold">Confirmar contraseña</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                   minlength="8" required>
                        </div>
                    </div>

                    <!-- Selector de Hogar (Crear nuevo vs Unirse a familia) -->
                    <div class="bg-light p-3 rounded-3 border mb-4">
                        <label class="form-label fw-semibold d-block mb-2">Configuración de Hogar / Despensa</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="modo_hogar" id="modo_nuevo" value="nuevo" checked>
                            <label class="form-check-label" for="modo_nuevo">Crear hogar nuevo</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="modo_hogar" id="modo_unirse" value="unirse">
                            <label class="form-check-label" for="modo_unirse">Unirme a un hogar existente</label>
                        </div>

                        <div id="box_nuevo_hogar" class="mt-3">
                            <label for="nombre_hogar" class="form-label small text-muted">Nombre de tu hogar</label>
                            <input type="text" class="form-control" id="nombre_hogar" name="nombre_hogar"
                                   placeholder="Ej. Hogar Familia Nieto" value="Mi Hogar">
                        </div>

                        <div id="box_unirse_hogar" class="mt-3 d-none">
                            <label for="id_hogar_existente" class="form-label small text-muted">Código ID del Hogar compartido</label>
                            <input type="number" class="form-control" id="id_hogar_existente" name="id_hogar_existente"
                                   placeholder="Ej. 1" min="1">
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-success btn-lg fw-semibold">
                            <i class="bi bi-person-plus-fill me-1"></i> Registrarme
                        </button>
                    </div>
                </form>

                <div class="text-center border-top pt-3">
                    <span class="text-muted small">¿Ya tienes una cuenta?</span>
                    <a href="<?= BASE_URL ?>/auth/login" class="text-success fw-semibold text-decoration-none small ms-1">
                        Inicia sesión aquí
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const radioNuevo = document.getElementById('modo_nuevo');
    const radioUnirse = document.getElementById('modo_unirse');
    const boxNuevo = document.getElementById('box_nuevo_hogar');
    const boxUnirse = document.getElementById('box_unirse_hogar');

    const toggleHogar = () => {
        if (radioUnirse.checked) {
            boxNuevo.classList.add('d-none');
            boxUnirse.classList.remove('d-none');
        } else {
            boxUnirse.classList.add('d-none');
            boxNuevo.classList.remove('d-none');
        }
    };

    radioNuevo.addEventListener('change', toggleHogar);
    radioUnirse.addEventListener('change', toggleHogar);
});
</script>
