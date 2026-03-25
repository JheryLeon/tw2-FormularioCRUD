<?php // -- nombre  : Johny Mauricio Mita Gutierrez -- Verificación del código 2026-03-15 ?>
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">
                <?php if (isset($user['id']) && $user['id']): ?>
                    Actualizar Usuario: <b><?php echo htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></b>
                <?php else: ?>
                    Crear Nuevo Usuario
                <?php endif; ?>
            </h3>
        </div>
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data" action="">
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre Completo</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input name="name" 
                               value="<?php echo htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                               class="form-control <?php echo !empty($errors['name']) ? 'is-invalid' : ''; ?>"
                               placeholder="Ej. Juan Pérez">
                    </div>
                    <div class="invalid-feedback d-block">
                        <?php echo $errors['name'] ?? ''; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nombre de Usuario (Username)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-at"></i></span>
                        <input name="username" 
                               value="<?php echo htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                               class="form-control <?php echo !empty($errors['username']) ? 'is-invalid' : ''; ?>"
                               placeholder="Ej. juanp88">
                    </div>
                    <div class="invalid-feedback d-block">
                        <?php echo $errors['username'] ?? ''; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Correo Electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" 
                               value="<?php echo htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                               class="form-control <?php echo !empty($errors['email']) ? 'is-invalid' : ''; ?>"
                               placeholder="correo@ejemplo.com">
                    </div>
                    <div class="invalid-feedback d-block">
                        <?php echo $errors['email'] ?? ''; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Teléfono / Celular</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-phone"></i></span>
                        <input type="tel" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                               class="form-control <?php echo !empty($errors['phone']) ? 'is-invalid' : ''; ?>"
                               placeholder="Ej. +54 11 1234 5678">
                    </div>
                    <div class="invalid-feedback d-block">
                        <?php echo $errors['phone'] ?? ''; ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Sitio Web</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-globe"></i></span>
                        <input type="url" name="website" 
                               value="<?php echo htmlspecialchars($user['website'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                               class="form-control <?php echo !empty($errors['website']) ? 'is-invalid' : ''; ?>"
                               placeholder="https://tusitio.com">
                    </div>
                    <div class="invalid-feedback d-block">
                        <?php echo $errors['website'] ?? ''; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold"><i class="bi bi-person-circle me-2"></i>Foto de Perfil</label>
                    
                    <?php if (isset($user['extension']) && $user['extension']): ?>
                        <div class="mb-3 p-3 bg-light rounded text-center">
                            <img class="img-thumbnail rounded-circle" style="width: 100px; height: 100px; object-fit: cover;" 
                                 src="users/images/<?php echo $user['id'] . '.' . $user['extension']; ?>" 
                                 alt="Foto actual">
                            <p class="small text-muted mt-2 mb-0">Imagen actual</p>
                        </div>
                    <?php endif; ?>

                    <div class="border rounded p-3 text-center" style="border-style: dashed !important;">
                        <input name="picture" type="file" class="form-control-file d-none" id="pictureInput<?php echo $user['id'] ?? ''; ?>" accept="image/*">
                        <label for="pictureInput<?php echo $user['id'] ?? ''; ?>" class="btn btn-outline-primary btn-sm mb-0">
                            <i class="bi bi-upload me-1"></i> Seleccionar imagen
                        </label>
                        <small class="form-text text-muted d-block mt-2">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</small>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg me-1"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-success px-5">
                        <i class="bi bi-check-lg me-1"></i> Guardar Cambios
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>