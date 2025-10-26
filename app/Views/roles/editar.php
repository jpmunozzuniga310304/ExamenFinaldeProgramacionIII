<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <?php
            // Estudiante: José Pablo Muñoz Zúñiga
            // Carrera: Ingeniería Informática
            // Materia: Programación III
            // Examén: Examén Final de Programación III

            // Validaciones de sesión para manejar errores del formulario
            $validation = session('validation'); ?>

            <!-- Título dinámico de la página -->

            <h1 class="mt-4"><?php echo $titulo ?></h1>

            <!-- Tarjeta que contiene el formulario -->

            <div class="card mb-4">

                <div class="card-body">

                    <!-- Formulario para modificar roles -->

                    <form action="<?php echo base_url(); ?>roles/modificar" autocomplete="off" method="POST">
                        <div class="form-group">

                            <!-- Campo oculto para identificar el rol que se está modificando -->

                            <input type="hidden" name="id" id="id" value="<?php echo $rol['id']; ?>">
                            <div class="row">

                                <!-- Campo para el nombre del rol -->

                                <div class="col-6 col-lg-6">
                                    <label for="nombre">Nombre:</label>
                                    <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Administrador"
                                        value="<?php echo $rol['nombre']; ?>" required>

                                    <!-- Mensaje de error si el campo 'nombre' tiene problemas -->

                                    <?php if ($validation && $validation->hasError('nombre')): ?>
                                        <span class="text-danger"><?= $validation->getError('nombre'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>

                                <!-- Campo para seleccionar el estado del rol -->

                                <div class="col-4 col-lg-4">
                                    <label for="estado">Estado:</label>
                                    <select class="form-control" name="estado" id="estado">

                                        <!-- Opciones: Activo o Inactivo -->

                                        <option value="1" <?php if ($rol['estado'] == 1) {
                                                                echo 'selected';
                                                            } ?>>Activo</option>
                                        <option value="0" <?php if ($rol['estado'] == 0) {
                                                                echo 'selected';
                                                            } ?>>Inactivo</option>
                                    </select>

                                    <!-- Mensaje de error si el campo 'estado' tiene problemas -->

                                    <?php if (session('validation') && session('validation')->getError('estado')): ?>
                                        <span class="text-danger"><?= $validation->getError('estado'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>

                                <!-- Campo para la fecha de creación del rol -->

                                <div class="col-6 col-lg-6">
                                    <label for="fecha_crea">Fecha Crea:</label>
                                    <input class="form-control" type="text" id="fecha_crea" name="fecha_crea" placeholder="2025-03-03 18:13:45"
                                        value="<?php echo $rol['fecha_crea']; ?>" required>
                                    <?php if ($validation && $validation->hasError('fecha_crea')): ?>
                                        <span class="text-danger"><?= $validation->getError('fecha_crea'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>

                                <!-- Campo para la fecha de modificación del rol -->

                                <div class="col-6 col-lg-6">
                                    <label for="fecha_modifica">Nombre:</label>
                                    <input class="form-control" type="text" id="fecha_modifica" name="fecha_modifica" placeholder="2025-04-10 08:53:48"
                                        value="<?php echo $rol['fecha_modifica']; ?>" required>

                                    <!-- Mensaje de error si el campo 'fecha_modifica' tiene problemas -->

                                    <?php if ($validation && $validation->hasError('fecha_modifica')): ?>
                                        <span class="text-danger"><?= $validation->getError('fecha_modifica'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>

                            </div>

                        </div>

                        <!-- Botones para actualizar o cancelar -->

                        <button type="submit" class="btn btn-success">Actualizar</button>
                        <a href="<?php echo base_url(); ?>roles" class="btn btn-danger">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </main>