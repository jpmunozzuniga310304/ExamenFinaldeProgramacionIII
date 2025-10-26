<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4"><?php echo $titulo ?></h1>
           
            <div class="card mb-4">

                <div class="card-body">
                <?php $validation = session('validation'); ?>

                    <form action="<?php echo base_url(); ?>categorias/guardar" autocomplete="off" method="POST">
                        <div class="form-group">                    
                            <div class="row">
                                <div class="col-6 col-lg-6">
                                    <label for="nombre">Nombre:</label>
                                    <input class="form-control" type="text" id="nombre" name="nombre" placeholder="Categoria de Metros" 
                                    value="<?php echo old('nombre');?>" autofocus>
                                    <?php if($validation && $validation->hasError('nombre')):?>
                                        <span class="text-danger"><?= $validation->getError('nombre'); ?></span>
                                    <?php endif; ?>
                                     <br>   
                                </div>
                            </div>                         
                        </div>
                        <button type="submit" class="btn btn-success">Registrar</button>
                        <a href="<?php echo base_url(); ?>categorias" class="btn btn-danger">Cancelar</a>
                    </form>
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