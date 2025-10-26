<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <?php $validation = session('validation'); ?>
            <div class="card mb-4">
                <div class="card-body">
                </br>


                    <form action="<?= base_url('usuarios/actualizarContrasena'); ?>" autocomplete="off" method="POST">

                        <div class="container mt-4">

                            <h2 class="text-center">Cambiar contraseña</h2>

                            <link href="<?= base_url('css/style.min.css'); ?>" rel="stylesheet" />
                            <link href="<?= base_url('css/styles.css'); ?>" rel="stylesheet" />
                            <script src="<?= base_url('js/all.js'); ?>" crossorigin="anonymous"></script>

                            <?php if (isset($validation)): ?>
                                <div class="alert alert-danger"><?= $validation->listErrors(); ?></div>
                            <?php endif; ?>

                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger"><?= $error; ?></div>
                            <?php endif; ?>

                            <div class="form-group mt-3">
                                <label for="password_actual">Contraseña actual:</label>
                                <input type="password" class="form-control" name="password_actual" id="password_actual" placeholder="Ingrese su contraseña actual" required>
                            </div>

                            <div class="form-group mt-3">
                                <label for="nueva_password">Nueva contraseña:</label>
                                <input type="password" class="form-control" name="nueva_password" id="nueva_password" placeholder="Ingrese su nueva contraseña" required>
                            </div>

                            <div class="form-group mt-3">
                                <label for="confirmar_password">Confirmar nueva contraseña:</label>
                                <input type="password" class="form-control" name="confirmar_password" id="confirmar_password" placeholder="Confirme su nueva contraseña" required>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="submit" class="btn btn-success">Actualizar contraseña</button>
                                <a href="<?= base_url('usuarios'); ?>" class="btn btn-danger">Cancelar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>