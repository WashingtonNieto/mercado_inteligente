<div class="row justify-content-center align-items-center py-4">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="bg-success bg-opacity-10 text-success d-inline-flex p-3 rounded-circle mb-2">
                        <i class="bi bi-cart-check-fill fs-2"></i>
                    </div>
                    <h1 class="h4 fw-bold mb-1">Bienvenido a <?= APP_NAME ?></h1>
                    <p class="text-muted small">Ingresa para gestionar tus compras, precios y despensa</p>
                </div>

                <form action="<?= BASE_URL ?>/auth/authenticate" method="POST" autocomplete="on">
                    <?= Security::csrfField() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email"
                                   placeholder="ejemplo@correo.com" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password"
                                   placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-success btn-lg fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
                        </button>
                    </div>
                </form>

                <div class="text-center border-top pt-3">
                    <span class="text-muted small">¿Aún no tienes cuenta?</span>
                    <a href="<?= BASE_URL ?>/auth/register" class="text-success fw-semibold text-decoration-none small ms-1">
                        Crear cuenta nueva
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
