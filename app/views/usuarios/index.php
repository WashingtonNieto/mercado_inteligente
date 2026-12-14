<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-people text-success me-2"></i>Miembros de <?= htmlspecialchars($_SESSION['nombre_hogar']) ?></h1>
        <p class="text-muted small mb-0">
            Comparte el código <strong>ID Hogar #<?= (int)$_SESSION['id_hogar'] ?></strong> con tu familia para que se unan al registrarse.
        </p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Último Acceso</th>
                    <th class="text-end">Guardar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($miembros as $m): ?>
                <tr>
                    <form action="<?= BASE_URL ?>/usuario/update" method="POST">
                        <?= Security::csrfField() ?>
                        <input type="hidden" name="id_usuario" value="<?= (int)$m['id_usuario'] ?>">
                        <td class="fw-semibold"><?= htmlspecialchars($m['nombre']) ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($m['email']) ?></td>
                        <td>
                            <select name="rol" class="form-select form-select-sm" style="width: 130px;">
                                <option value="admin" <?= $m['rol'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                                <option value="miembro" <?= $m['rol'] === 'miembro' ? 'selected' : '' ?>>Miembro</option>
                            </select>
                        </td>
                        <td>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="activo" value="1"
                                       <?= (int)$m['activo'] === 1 ? 'checked' : '' ?>>
                            </div>
                        </td>
                        <td class="small text-muted"><?= htmlspecialchars($m['ultimo_acceso'] ?? 'Nunca') ?></td>
                        <td class="text-end">
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </td>
                    </form>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
