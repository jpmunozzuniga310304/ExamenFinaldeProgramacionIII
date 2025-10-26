<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <?php 

            // Estudiante: José Pablo Muñoz Zúñiga
            // Carrera: Ingeniería Informática
            // Materia: Programación III
            // Examén: Examén Final de Programación III
                
            // Validaciones de sesión, se utiliza para manejar errores en los formularios

            $validation = session('validation'); ?>

            <!-- Título dinámico -->

            <h1 class="mt-4"><?php echo $titulo ?></h1>

            <!-- Mostrar errores de validación -->

            <?php if (isset($validation)) { ?>

                <div class="alert alert-danger">

                    <!-- Lista de errores de validación -->

                    <?php echo $validation->listErrors(); ?>
                </div>

            <?php } ?>

            <!-- Tarjeta que contiene el formulario -->

            <div class="card mb-4">

                <div class="card-body">

                    <!-- Formulario para registrar roles -->

                    <form action="<?php echo base_url(); ?>roles/guardar" autocomplete="off" method="POST">
                        <div class="form-group">
                            <div class="row">

                                <!-- Campo para el nombre del rol -->

                                <div class="col-6 col-lg-6">
                                    <label for="nombre">Nombre:</label>
                                    <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Administrador"
                                        value="<?php echo old('nombre'); ?>" required>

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
                                        <option value="1" selected>Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>

                                    <!-- Mensaje de error si el campo 'estado' tiene problemas -->

                                    <?php if (session('validation') && session('validation')->getError('estado')): ?>
                                        <span class="text-danger"><?= $validation->getError('estado'); ?></span>
                                    <?php endif; ?>
                                    <br>
                                </div>

                            </div>

                        <!-- Botones para registrar o cancelar -->

                        </div>
                        <button type="submit" class="btn btn-success">Registrar</button>
                        <a href="<?php echo base_url(); ?>roles" class="btn btn-danger">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </main>