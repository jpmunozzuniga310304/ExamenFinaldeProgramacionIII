<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <?php $validation = session('validation'); ?>

            <h1 class="mt-4"><?php echo $titulo ?></h1>

            <div class="card mb-4">

                <div class="card-body">

                    <form action="<?php echo base_url(); ?>cajas/modificar" autocomplete="off" method="POST">
                        <div class="form-group">
                            <input type="hidden" name="id" id="id" value="<?php echo $caja['id']; ?>">
                            <div class="row">
                                <div class="col-6 col-lg-6">
                                    <label for="numero_caja">Numero Caja:</label>
                                    <input class="form-control" type="text" id="numero_caja" maxlength="1" name="numero_caja" placeholder="1"
                                        value="<?php echo $caja['numero_caja']; ?>" autofocus required>
                                    <?php if ($validation && $validation->hasError('numero_caja')): ?>
                                        <span class="text-danger"><?= $validation->getError('numero_caja'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>
                                <div class="col-6 col-lg-6">
                                    <label for="nombre">Nombre:</label>
                                    <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Caja General"
                                        value="<?php echo $caja['nombre']; ?>" required>
                                    <?php if ($validation && $validation->hasError('nombre')): ?>
                                        <span class="text-danger"><?= $validation->getError('nombre'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>

                            </div>

                        </div>
                        <div class="row">
                            <div class="col-6 col-lg-6">
                                <label for="folio">Folio:</label>
                                <select class="form-control" name="folio" id="folio">
                                    <option value="">Seleccione...</option>
                                    <option value="1" <?php if ($caja['folio'] == 1) {
                                                            echo 'selected';
                                                        } ?>>SI</option>
                                    <option value="0" <?php if ($caja['folio'] == 0) {
                                                            echo 'selected';
                                                        } ?>>NO</option>
                                </select>
                                <?php if (session('validation') && session('validation')->getError('folio')): ?>
                                    <span class="text-danger"><?= $validation->getError('folio'); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-6 col-lg-6">
                                <label for="estado">Estado:</label>
                                <select class="form-control" name="estado" id="estado">
                                    <option value="1" <?php if ($caja['estado'] == 1) {
                                                            echo 'selected';
                                                        } ?>>Activo</option>
                                    <option value="0" <?php if ($caja['estado'] == 0) {
                                                            echo 'selected';
                                                        } ?>>Inactivo</option>
                                </select>
                                <?php if (session('validation') && session('validation')->getError('estado')): ?>
                                    <span class="text-danger"><?= $validation->getError('estado'); ?></span>
                                <?php endif; ?>
                                <br>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Actualizar</button>
                        <a href="<?php echo base_url(); ?>cajas" class="btn btn-danger">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </main>