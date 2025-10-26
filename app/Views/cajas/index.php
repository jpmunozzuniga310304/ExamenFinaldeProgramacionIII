<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4"><?php echo $titulo; ?></h1>
            <div>
                <p>
                    <a href="<?php echo base_url(); ?>cajas/registrar" class="btn btn-info">Registrar</a>
                    <a href="<?php echo base_url(); ?>cajas/eliminadas" class="btn btn-warning">Eliminadas</a>
                </p>

            </div>


            <div class="card mb-4">

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatablesSimple" class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Numero Caja</th>
                                    <th>Nombre</th>
                                    <th>Folio</th>
                                    <th>Estado</th>
                                    <th>Fecha Crea</th>
                                    <th>Fecha Modifica</th>
                                    <th>Opciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($datos as $dato) { ?>
                                    <tr>
                                        <td><?php echo $dato['id']; ?></td>
                                        <td><?php echo $dato['numero_caja']; ?></td>
                                        <td><?php echo $dato['nombre']; ?></td>
                                        <td><?php echo $dato['folio']; ?></td>
                                        <td><?php echo $dato['estado']; ?></td>
                                        <td><?php echo $dato['fecha_crea']; ?></td>
                                        <td><?php echo $dato['fecha_modifica']; ?></td>
                                        <td>
                                            <a href="<?php echo base_url(); ?>cajas/editar/<?php echo $dato['id']; ?>"
                                                class="btn btn-warning"><i class="fas fa-pencil-alt"></i></a>
                                            <a href="#" data-href="<?php echo base_url(); ?>cajas/eliminar/<?php echo $dato['id']; ?>"
                                                data-bs-toggle="modal" data-bs-target="#modal-confirma" data-placement="top" title="Eliminar Registro" class="btn btn-danger"><i class="fas fa-trash"></i></a>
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

    <div class="modal fade" id="modal-confirma" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Eliminar Registro</h5>
                    <button type="button" class="close" data-dismiss="modal" id="cerrar" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Desea eliminar este registro?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="cancelar-modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="no-modal">No</button>
                    <a class="btn btn-success btn-ok">Sí</a>
                </div>
            </div>
        </div>
    </div>