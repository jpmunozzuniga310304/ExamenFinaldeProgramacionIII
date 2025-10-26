<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <?php $validation = session('validation'); ?>

            <h1 class="mt-4"><?php echo $titulo ?></h1>

            <div class="card mb-4">

                <div class="card-body">

                    <form action="<?php echo base_url(); ?>usuarios/modificar" autocomplete="off" method="POST">
                        <div class="form-group">
                            <input type="hidden" name="id" id="id" value="<?php echo $usuario['id']; ?>">
                            <div class="row">
                                <div class="col-6 col-lg-6">
                                    <label for="usuario">Usuario:</label>
                                    <input class="form-control" type="text" id="usuario" name="usuario" placeholder="msoto"
                                        value="<?php echo $usuario['usuario']; ?>" required>
                                    <?php if ($validation && $validation->hasError('usuario')): ?>
                                        <span class="text-danger"><?= $validation->getError('usuario'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>                           
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-6 col-lg-6">
                                    <label for="nombre">Nombre:</label>
                                    <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Mauricio Soto"
                                        value="<?php echo $usuario['nombre']; ?>" required>
                                    <?php if ($validation && $validation->hasError('nombre')): ?>
                                        <span class="text-danger"><?= $validation->getError('nombre'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>
                                <div class="col-6 col-lg-6">
                                    <label for="caja">Caja:</label>
                                    <select class="form-control 
                                    <?= session('validation') && session('validation')->getError('caja') ? 'is-invalid' : '' ?>"
                                        name="caja" id="caja">
                                        <option value="">Seleccione...</option>
                                        <?php foreach ($cajas as $caja) { ?>
                                            <option value="<?= $caja['id']; ?>" <?php if ($caja['id'] == $usuario['id_caja']) {
                                                                                    echo 'selected';
                                                                                } ?>>
                                                <?= $caja['nombre']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>


                                    <?php if (session('validation') && session('validation')->getError('caja')): ?>
                                        <span class="text-danger"><?= $validation->getError('caja'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>
                            </div>
                            <br>
                        </div>

                        <div class="row">
                            <div class="col-6 col-lg-6">
                                <label for="rol">Rol:</label>
                                <select class="form-control 
                                    <?= session('validation') && session('validation')->getError('rol') ? 'is-invalid' : '' ?>"
                                    name="rol" id="rol">
                                    <option value="" selected>Seleccione...</option>
                                    <?php foreach ($roles as $rol) { ?>
                                        <option value="<?php echo $rol['id']; ?>" <?php if ($rol['id'] == $usuario['id_rol']) {
                                                                                        echo 'selected';
                                                                                    } ?>>
                                            <?php echo $rol['nombre']; ?>
                                        </option>
                                    <?php } ?>
                                </select>


                                <?php if (session('validation') && session('validation')->getError('rol')): ?>
                                    <span class="text-danger"><?= $validation->getError('rol'); ?></span>
                                <?php endif; ?>

                            </div>
                            <div class="col-4 col-lg-4">
                                <label for="estado">Estado:</label>
                                <select class="form-control" name="estado" id="estado">
                                    <option value="1" <?php if ($usuario['estado'] == 1) {
                                                            echo 'selected';
                                                        } ?>>Activo</option>
                                    <option value="0" <?php if ($usuario['estado'] == 0) {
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
                        <a href="<?php echo base_url(); ?>usuarios" class="btn btn-danger">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </main>