<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
        <?php $validation = session('validation'); ?>

            <h1 class="mt-4"><?php echo $titulo ?></h1>

            <div class="card mb-4">

                <div class="card-body">

                    <form action="<?php echo base_url(); ?>productos/modificar" autocomplete="off" method="POST">
                        <div class="form-group">                
                            <input type="hidden" name="id" id="id" value="<?php echo $producto['id']; ?>">
                            <div class="row">
                                <div class="col-6 col-lg-6">
                                    <label for="Codigo">Codigo:</label>
                                    <input class="form-control" type="text" id="codigo" maxlength="10" name="codigo" placeholder="0035789"
                                        value="<?php echo $producto['codigo']; ?>" autofocus required>
                                    <?php if ($validation && $validation->hasError('codigo')): ?>
                                        <span class="text-danger"><?= $validation->getError('codigo'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>
                                <div class="col-6 col-lg-6">
                                    <label for="nombre">Nombre:</label>
                                    <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Celular"
                                        value="<?php echo $producto['nombre']; ?>" required>
                                    <?php if ($validation && $validation->hasError('nombre')): ?>
                                        <span class="text-danger"><?= $validation->getError('nombre'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>

                            </div>

                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-6 col-lg-6">
                                    <label for="unidad">Unidad:</label>
                                    <select class="form-control 
                                    <?= session('validation') && session('validation')->getError('unidad') ? 'is-invalid' : '' ?>" 
                                    name="unidad" id="unidad">
                                        <option value="">Seleccione...</option>
                                        <?php foreach ($unidades as $unidad) { ?>
                                            <option value="<?= $unidad['id']; ?>" <?php if($unidad['id']==$producto['id_unidad']){echo 'selected';}?>>
                                            <?= $unidad['nombre']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <?php if (session('validation') && session('validation')->getError('unidad')): ?>
                                        <span class="text-danger"><?= $validation->getError('unidad'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>
                                <div class="col-6 col-lg-6">
                                    <label for="categoria">Categoria:</label>
                                    <select class="form-control 
                                    <?= session('validation') && session('validation')->getError('categoria') ? 'is-invalid' : '' ?>"
                                        name="categoria" id="categoria">
                                        <option value="" selected>Seleccione...</option>
                                        <?php foreach ($categorias as $categoria) { ?>
                                            <option value="<?php echo $categoria['id']; ?>" <?php if($categoria['id']==$producto['id_categoria']){echo 'selected';}?>>
                                                <?php echo $categoria['nombre']; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <?php if (session('validation') && session('validation')->getError('categoria')): ?>
                                        <span class="text-danger"><?= $validation->getError('categoria'); ?></span>
                                    <?php endif; ?>

                                </div>

                            </div>
                            <br>
                        </div>
                        <div class="row">
                            <div class="col-4 col-lg-4">
                                <label for="precioventa">Precio de Venta:</label>
                                <input class="form-control" type="number" step="any" id="precioventa" name="precioventa"
                                    value="<?php echo $producto['precioventa']; ?>" required>
                                <?php if (session('validation') && session('validation')->getError('precioventa')): ?>
                                    <span class="text-danger"><?= $validation->getError('precioventa'); ?></span>
                                <?php endif; ?>
                                <br>
                            </div>
                            <div class="col-4 col-lg-4">
                                <label for="preciocompra">Precio Compra:</label>
                                <input class="form-control" type="number" step="any" id="preciocompra" name="preciocompra"
                                    value="<?php echo $producto['preciocompra']; ?>" required>
                                <?php if (session('validation') && session('validation')->getError('preciocompra')): ?>
                                    <span class="text-danger"><?= $validation->getError('preciocompra'); ?></span>
                                <?php endif; ?>
                                <br>
                            </div>
                            <div class="col-4 col-lg-4">
                                <label for="existencias">Existencias:</label>
                                <input class="form-control" type="number" id="existencias" name="existencias"
                                    value="<?php echo $producto['existencias']; ?>" required>
                                <?php if (session('validation') && session('validation')->getError('existencias')): ?>
                                    <span class="text-danger"><?= $validation->getError('existencias'); ?></span>
                                <?php endif; ?>
                                <br>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-4 col-lg-4">
                                <label for="stock">Stock Minimo:</label>
                                <input class="form-control" type="number" id="stock_minimo" name="stock_minimo"
                                    value="<?php echo $producto['stock_minimo']; ?>" required>
                                <?php if (session('validation') && session('validation')->getError('stock_minimo')): ?>
                                    <span class="text-danger"><?= $validation->getError('stock_minimo'); ?></span>
                                <?php endif; ?>
                                <br>
                            </div>
                            <div class="col-4 col-lg-4">
                                <label for="activo">Patrimoniable:</label>
                                <select class="form-control" name="activo" id="activo">
                                    <option value="">Seleccione...</option>
                                    <option value="1"<?php if($producto['activo'] == 1){echo 'selected';}?>>SI</option>
                                    <option value="0"<?php if($producto['activo'] == 0){echo 'selected';}?>>NO</option>
                                </select>
                                <?php if (session('validation') && session('validation')->getError('activo')): ?>
                                    <span class="text-danger"><?= $validation->getError('activo'); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-4 col-lg-4">
                                <label for="estado">Estado:</label>
                                <select class="form-control" name="estado" id="estado">
                                    <option value="1"<?php if($producto['estado'] == 1){echo 'selected';}?>>Activo</option>
                                    <option value="0"<?php if($producto['estado'] == 0){echo 'selected';}?>>Inactivo</option>
                                </select>
                                <?php if (session('validation') && session('validation')->getError('estado')): ?>
                                    <span class="text-danger"><?= $validation->getError('estado'); ?></span>
                                <?php endif; ?>
                                <br>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">Actualizar</button>
                        <a href="<?php echo base_url(); ?>productos" class="btn btn-danger">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </main>