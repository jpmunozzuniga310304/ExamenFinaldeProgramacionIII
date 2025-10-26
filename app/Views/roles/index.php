<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">

            <!-- Estudiante: José Pablo Muñoz Zúñiga, Carrera: Ingeniería Informática, Materia: Programación III, Examén: Examén Final de Programación III -->

            <!-- Título dinámico de la página -->

            <h1 class="mt-4"><?php echo $titulo; ?></h1>

            <!-- Enlaces de acción -->

            <div>
                <p>

                    <!-- Botón para registrar un nuevo rol -->

                    <a href="<?php echo base_url(); ?>roles/registrar" class="btn btn-info">Registrar</a>

                    <!-- Botón para mostrar roles eliminados -->

                    <a href="<?php echo base_url(); ?>roles/eliminados" class="btn btn-warning">Eliminados</a>
                </p>

            </div>

            <!-- Tarjeta que contiene la tabla -->

            <div class="card mb-4">

                <div class="card-body">
                    
                    <!-- Tabla responsiva -->
      
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>

                                    <!-- Encabezados de la tabla -->

                                    <th>Id</th>
                                    <th>Nombre</th>
                                    <th>Estado</th>
                                    <th>Fecha Crea</th>
                                    <th>Fecha Modifica</th>
                                    <th>Opciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                <!-- Iteración para mostrar datos de los roles -->

                                <?php foreach ($datos as $dato) { ?>
                                    <tr>

                                        <!-- Valores dinámicos obtenidos del array $datos -->

                                        <td><?php echo $dato['id']; ?></td>
                                        <td><?php echo $dato['nombre']; ?></td>
                                        <td><?php echo $dato['estado']; ?></td>
                                        <td><?php echo $dato['fecha_crea']; ?></td>
                                        <td><?php echo $dato['fecha_modifica']; ?></td>
                                        <td>

                                            <!-- Botón para editar un registro -->

                                            <a href="<?php echo base_url(); ?>roles/editar/<?php echo $dato['id'] ?>"
                                                class="btn btn-warning"><i class="fas fa-pencil-alt"></i></a>

                                            <!-- Botón para eliminar un registro, con modal de confirmación -->

                                            <a href="#" data-href="<?php echo base_url(); ?>roles/eliminar/<?php echo $dato['id'] ?>"
                                                data-bs-toggle="modal" data-bs-target="#modal-confirma" data-placement="top" title="Eliminar Registro"
                                                class="btn btn-danger btn-ok"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal de confirmación para eliminar un registro -->

    <div class="modal fade" id="modal-confirma" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">

                    <!-- Título del modal -->

                    <h5 class="modal-title" id="modalLabel">Eliminar Registro</h5>
                    <button type="button" class="close" data-dismiss="modal" id="cerrar" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Desea eliminar este registro?</p>
                </div>
                <div class="modal-footer">

                    <!-- Botones de acción dentro del modal -->

                    <button type="button" class="btn btn-danger" id="cancelar-modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="no-modal">No</button>
                    <a class="btn btn-success btn-ok">Sí</a>
                </div>
            </div>
        </div>
    </div>